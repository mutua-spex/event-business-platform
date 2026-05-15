# Event Business Platform

A PHP + MySQL multi-role event management platform with three roles:

- **Admin** – create and oversee events, approve vendor offers, manage users, export reports
- **Vendor** – maintain a service profile and offer services to events
- **Employee** – browse events and register to attend

## Setup (XAMPP / WAMP)

1. Copy this folder into `htdocs/event-business-platform/`
2. Open phpMyAdmin and import `database/schema.sql`
3. The schema seeds an admin user — but the seeded password hashes are placeholders.
   The cleanest approach: open `register.php` and create your own admin/vendor/employee accounts,
   OR run this once in PHP to set the admin password:

   ```php
   <?php
   require __DIR__ . '/includes/db.php';
   $hash = password_hash('admin123', PASSWORD_DEFAULT);
   $pdo->prepare("UPDATE users SET password=? WHERE email='admin@platform.com'")->execute([$hash]);
   echo 'done';
   ```

4. Visit: `http://localhost/event-business-platform/`

## Database Tables

- **users** – id, name, email, password, role (admin/vendor/employee), phone
- **vendors** – vendor profile linked to a user (company, category, price)
- **events** – id, title, description, event_date, location, capacity, status, created_by
- **event_vendors** – vendor service offers tied to events (pending/approved/rejected)
- **registrations** – employee registrations for events

## Roles & Permissions

| Action | Admin | Vendor | Employee |
|---|---|---|---|
| Create/edit/delete events | ✓ | | |
| Approve vendor offers | ✓ | | |
| Offer services to events | | ✓ | |
| Register for events | | | ✓ |
| View reports / export CSV | ✓ | | |

Default admin: `admin@platform.com` / `admin123` (after running the password update step above).
# event-business-platform
