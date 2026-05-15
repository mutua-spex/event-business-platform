<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$id = (int)($_GET['id'] ?? 0);
$ev = ['title'=>'','description'=>'','event_date'=>'','location'=>'','capacity'=>50,'status'=>'upcoming'];
if ($id) {
    $s = $pdo->prepare("SELECT * FROM events WHERE id=?"); $s->execute([$id]);
    $ev = $s->fetch() ?: $ev;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    foreach (['title','description','event_date','location','capacity','status'] as $k) $ev[$k] = trim($_POST[$k] ?? '');
    if (!$ev['title'] || !$ev['event_date'] || !$ev['location']) $errors[] = 'Title, date and location required.';
    if (!$errors) {
        $u = current_user();
        if ($id) {
            $pdo->prepare("UPDATE events SET title=?,description=?,event_date=?,location=?,capacity=?,status=? WHERE id=?")
                ->execute([$ev['title'],$ev['description'],$ev['event_date'],$ev['location'],(int)$ev['capacity'],$ev['status'],$id]);
        } else {
            $pdo->prepare("INSERT INTO events (title,description,event_date,location,capacity,status,created_by) VALUES (?,?,?,?,?,?,?)")
                ->execute([$ev['title'],$ev['description'],$ev['event_date'],$ev['location'],(int)$ev['capacity'],$ev['status'],$u['id']]);
        }
        header('Location: dashboard.php'); exit;
    }
}
$pageTitle = $id ? 'Edit Event' : 'Create Event';
include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width:680px;margin:0 auto">
  <h1><?= $id?'Edit':'Create' ?> Event</h1>
  <?php foreach ($errors as $er): ?><div class="alert alert-error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <div class="field"><label>Title</label><input name="title" required value="<?= e($ev['title']) ?>"></div>
    <div class="field"><label>Description</label><textarea name="description" rows="4"><?= e($ev['description']) ?></textarea></div>
    <div class="field"><label>Date & Time</label><input type="datetime-local" name="event_date" required value="<?= e(str_replace(' ','T',substr($ev['event_date'],0,16))) ?>"></div>
    <div class="field"><label>Location</label><input name="location" required value="<?= e($ev['location']) ?>"></div>
    <div class="field"><label>Capacity</label><input type="number" min="1" name="capacity" value="<?= (int)$ev['capacity'] ?>"></div>
    <div class="field"><label>Status</label>
      <select name="status">
        <?php foreach (['upcoming','ongoing','completed','cancelled'] as $s): ?>
          <option value="<?= $s ?>" <?= $ev['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary">Save</button>
    <a href="dashboard.php" class="btn btn-ghost">Cancel</a>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
