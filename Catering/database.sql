CREATE DATABASE IF NOT EXISTS catering_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catering_db;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  account_type VARCHAR(30) NOT NULL DEFAULT 'Individual',
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','manager','customer') NOT NULL DEFAULT 'customer',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS menu_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(60) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) NOT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  event_name VARCHAR(120) NOT NULL,
  event_date DATE NOT NULL,
  guests INT NOT NULL,
  location VARCHAR(255),
  status ENUM('pending','approved','completed','cancelled') NOT NULL DEFAULT 'pending',
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS booking_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT NOT NULL,
  menu_item_id INT NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

INSERT INTO users (full_name,email,password_hash,role) VALUES
('System Administrator','admin@catering.local','$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy','admin'),
('Catering Manager','manager@catering.local','$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy','manager'),
('Demo Customer','customer@catering.local','$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy','customer');

INSERT INTO menu_items (name,category,description,price) VALUES
('Chicken Feast','Main Dish','Seasoned chicken meal with rice and vegetables',450.00),
('Pasta Primavera','Main Dish','Pasta with seasonal vegetables',350.00),
('Garden Salad','Appetizer','Fresh mixed greens and dressing',180.00),
('Chocolate Cake','Dessert','Chocolate celebration cake',220.00);

