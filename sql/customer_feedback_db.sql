-- --------------------------------------------------------
-- Database: customer_feedback_db
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS customer_feedback_db;
USE customer_feedback_db;

-- --------------------------------------------------------
-- Table structure for `customers`
-- --------------------------------------------------------
CREATE TABLE customers (
  customer_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  contact VARCHAR(15),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for `admins`
-- --------------------------------------------------------
CREATE TABLE admins (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for `products`
-- --------------------------------------------------------
CREATE TABLE products (
  product_id INT AUTO_INCREMENT PRIMARY KEY,
  product_name VARCHAR(150) NOT NULL,
  category VARCHAR(100) NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- --------------------------------------------------------
-- Table structure for `feedback`
-- --------------------------------------------------------
CREATE TABLE feedback (
  feedback_id INT AUTO_INCREMENT PRIMARY KEY,
  customer_id INT NOT NULL,
  product_id INT NOT NULL,
  rating INT CHECK (rating BETWEEN 1 AND 5),
  comments TEXT,
  feedback_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (customer_id) REFERENCES customers(customer_id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- --------------------------------------------------------
-- Default Admin Account
-- --------------------------------------------------------
INSERT INTO admins (username, password)
VALUES ('admin@gmail.com', SHA2('Admin@123', 256));

-- --------------------------------------------------------
-- Sample Fashion Products
-- --------------------------------------------------------
INSERT INTO products (product_name, category, price, description, image) VALUES
('Classic White T-Shirt', 'Clothing', 2500.00, 'Soft cotton T-shirt for everyday wear', 'white_tshirt.jpg'),
('Denim Jeans', 'Clothing', 5200.00, 'Slim fit blue denim jeans', 'denim_jeans.jpg'),
('Leather Handbag', 'Accessories', 8900.00, 'Elegant brown leather handbag', 'leather_handbag.jpg'),
('Running Sneakers', 'Footwear', 11500.00, 'Comfortable lightweight sneakers', 'running_sneakers.jpg'),
('Summer Dress', 'Clothing', 7500.00, 'Floral printed dress for casual wear', 'summer_dress.jpg');
