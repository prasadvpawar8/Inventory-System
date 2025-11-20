-- inventory_db.sql: schema + sample data + stored procedure
CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- core tables
CREATE TABLE IF NOT EXISTS suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150),
  phone VARCHAR(50),
  address TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  supplier_id INT,
  sku VARCHAR(64) UNIQUE,
  name VARCHAR(200) NOT NULL,
  description TEXT,
  price DECIMAL(10,2) DEFAULT 0,
  stock INT DEFAULT 0,
  min_stock INT DEFAULT 5,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(200),
  status ENUM('pending','processed','cancelled') DEFAULT 'pending',
  total_amount DECIMAL(12,2) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  qty INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  type VARCHAR(50),
  message TEXT,
  seen TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- authentication
CREATE TABLE IF NOT EXISTS roles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  email VARCHAR(150),
  password VARCHAR(255) NOT NULL,
  role_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- sample roles and admin user (password: admin123)
INSERT IGNORE INTO roles (id, name) VALUES (1,'admin'), (2,'staff');

INSERT IGNORE INTO users (username, email, password, role_id)
VALUES ('admin', 'admin@example.com', '$2y$10$Qm2w9ZkI3/NjN3jG7KkUWevGJ2Jk6q6bWv1fVZLkQ8rKz7q0QmCwy', 1);

-- stored procedure for order processing
DELIMITER $$
CREATE PROCEDURE IF NOT EXISTS sp_process_order(
  IN p_customer_name VARCHAR(200),
  IN p_items JSON,
  OUT p_order_id INT
)
BEGIN
  DECLARE v_total DECIMAL(12,2) DEFAULT 0;
  DECLARE v_prod_id INT;
  DECLARE v_qty INT;
  DECLARE v_price DECIMAL(10,2);
  DECLARE v_idx INT DEFAULT 0;
  DECLARE v_len INT;

  INSERT INTO orders (customer_name, status, total_amount) VALUES (p_customer_name, 'pending', 0);
  SET p_order_id = LAST_INSERT_ID();

  SET v_len = JSON_LENGTH(p_items);
  WHILE v_idx < v_len DO
    SET v_prod_id = JSON_EXTRACT(p_items, CONCAT('$[', v_idx, '].product_id'));
    SET v_qty = JSON_EXTRACT(p_items, CONCAT('$[', v_idx, '].qty'));
    SELECT price INTO v_price FROM products WHERE id = v_prod_id;
    INSERT INTO order_items (order_id, product_id, qty, unit_price) VALUES (p_order_id, v_prod_id, v_qty, v_price);
    SET v_total = v_total + (v_price * v_qty);
    UPDATE products SET stock = stock - v_qty WHERE id = v_prod_id;
    IF (SELECT stock FROM products WHERE id = v_prod_id) <= (SELECT min_stock FROM products WHERE id = v_prod_id) THEN
      INSERT INTO notifications (type, message) VALUES ('low_stock', CONCAT('Product ID ', v_prod_id, ' is low on stock'));
    END IF;
    SET v_idx = v_idx + 1;
  END WHILE;

  UPDATE orders SET total_amount = v_total, status = 'processed' WHERE id = p_order_id;
END $$
DELIMITER ;

-- sample supplier and product
INSERT IGNORE INTO suppliers (id, name, email, phone, address) VALUES
(1, 'Default Supplier', 'supplier@example.com', '9999999999', '123 Supply St, Anytown, USA'),
(2, 'Tech Parts Inc.', 'contact@techparts.com', '555-123-4567', '456 Tech Ave, Silicon Valley, USA'),
(3, 'Office Goods Co.', 'sales@officegoods.co', '555-987-6543', '789 Business Rd, Metropolis, USA'),
(4, 'Global Imports', 'support@globalimports.net', '555-555-5555', '101 Portside Dr, Seatown, USA');
INSERT IGNORE INTO products (id, supplier_id, sku, name, description, price, stock, min_stock) VALUES
(1,1,'SKU-1001','Sample Product A','Sample product A description',100.00,20,5),
(2,1,'SKU-1002','Sample Product B','Sample product B description',50.00,3,5);
