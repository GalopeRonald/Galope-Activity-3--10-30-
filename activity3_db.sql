-- Database: activity3_db
CREATE DATABASE IF NOT EXISTS activity3_db;
USE activity3_db;

-- Table: users
CREATE TABLE users (
  user_id INT(11) AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(50),
  last_name VARCHAR(50),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample users
INSERT INTO users (first_name, last_name, email, password) VALUES
('Ronald', 'Galope', 'ronald@example.com', '123456'),
('Maria', 'Santos', 'maria@example.com', 'abcdef');

-- Table: products
CREATE TABLE products (
  product_id INT(11) AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(100),
  description TEXT,
  price DECIMAL(10,2),
  stock INT(11),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert sample products
INSERT INTO products (product_name, description, price, stock) VALUES
('Laptop', '14-inch display, 8GB RAM', 45000.00, 10),
('Mouse', 'Wireless mouse', 500.00, 50);
