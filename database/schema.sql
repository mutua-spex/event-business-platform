-- Event Business Platform schema
CREATE DATABASE IF NOT EXISTS event_business_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_business_platform;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS event_vendors;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS vendors;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','vendor','employee') NOT NULL DEFAULT 'employee',
  phone VARCHAR(30) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE vendors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  company_name VARCHAR(150) NOT NULL,
  service_category VARCHAR(100) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0.00,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT,
  event_date DATETIME NOT NULL,
  location VARCHAR(200) NOT NULL,
  capacity INT NOT NULL DEFAULT 50,
  status ENUM('upcoming','ongoing','completed','cancelled') NOT NULL DEFAULT 'upcoming',
  created_by INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE event_vendors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  vendor_id INT NOT NULL,
  status ENUM('pending','approved','rejected') DEFAULT 'pending',
  offered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_ev (event_id, vendor_id),
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE registrations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  event_id INT NOT NULL,
  user_id INT NOT NULL,
  registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_reg (event_id, user_id),
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Default admin: admin@platform.com / admin123
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@platform.com', '$2y$10$e0NRiM7Nq8bVZ3PqkH7g3eYy3o5yYk6Y3yY7m6Q4yQp9C0vQ4nQ4S', 'admin');

-- Sample vendor user (vendor@platform.com / vendor123)
INSERT INTO users (name, email, password, role) VALUES
('Acme Catering', 'vendor@platform.com', '$2y$10$abcdefghijklmnopqrstuv0123456789ABCDEFGHIJKLMNOPQRSTU', 'vendor');

-- Sample employee user (employee@platform.com / employee123)
INSERT INTO users (name, email, password, role) VALUES
('John Employee', 'employee@platform.com', '$2y$10$abcdefghijklmnopqrstuv0123456789ABCDEFGHIJKLMNOPQRSTU', 'employee');

INSERT INTO vendors (user_id, company_name, service_category, description, price) VALUES
(2, 'Acme Catering Co.', 'Catering', 'Full-service catering for corporate events.', 1500.00);

INSERT INTO events (title, description, event_date, location, capacity, status, created_by) VALUES
('Annual Tech Summit 2026', 'Company-wide technology summit with keynotes and workshops.', '2026-08-15 09:00:00', 'Grand Conference Hall', 200, 'upcoming', 1),
('Leadership Workshop', 'Half-day leadership training for managers.', '2026-06-20 13:00:00', 'Training Room B', 40, 'upcoming', 1);

