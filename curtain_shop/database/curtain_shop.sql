-- Import from the server-level Import tab in phpMyAdmin, OR use the app's setup button.
CREATE DATABASE IF NOT EXISTS curtain_shop_ft CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE curtain_shop_ft;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 fullname VARCHAR(100) NOT NULL,
 email VARCHAR(180) NOT NULL UNIQUE,
 phone CHAR(11) NOT NULL,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','manager','seller','customer') NOT NULL,
 status ENUM('Pending','Active','Disabled') NOT NULL,
 employee_id VARCHAR(40) UNIQUE,
 details TEXT NOT NULL,
 photo VARCHAR(90),
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL UNIQUE,
 description VARCHAR(240) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS suppliers (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 phone CHAR(11) NOT NULL,
 address VARCHAR(240) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 category_id INT NOT NULL,
 supplier_id INT NOT NULL,
 color VARCHAR(40) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 stock INT UNSIGNED NOT NULL,
 FOREIGN KEY (category_id) REFERENCES categories(id),
 FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS clients (
 id INT AUTO_INCREMENT PRIMARY KEY,
 seller_id INT NOT NULL,
 name VARCHAR(100) NOT NULL,
 phone CHAR(11) NOT NULL,
 address VARCHAR(240) NOT NULL,
 FOREIGN KEY (seller_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS addresses (
 id INT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 label VARCHAR(60) NOT NULL,
 phone CHAR(11) NOT NULL,
 address VARCHAR(240) NOT NULL,
 FOREIGN KEY (customer_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sales (
 id INT AUTO_INCREMENT PRIMARY KEY,
 seller_id INT NOT NULL,
 client_id INT NOT NULL,
 product_id INT NOT NULL,
 quantity INT UNSIGNED NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 payment ENUM('Cash','Card','Mobile banking') NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (seller_id) REFERENCES users(id),
 FOREIGN KEY (client_id) REFERENCES clients(id),
 FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 customer_id INT NOT NULL,
 address_id INT NOT NULL,
 product_id INT NOT NULL,
 quantity INT UNSIGNED NOT NULL,
 unit_price DECIMAL(10,2) NOT NULL,
 delivery VARCHAR(240) NOT NULL,
 phone CHAR(11) NOT NULL,
 status ENUM('Pending','Confirmed','Delivered','Cancelled') DEFAULT 'Pending' NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (customer_id) REFERENCES users(id),
 FOREIGN KEY (address_id) REFERENCES addresses(id),
 FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS installation (
 id INT PRIMARY KEY, installed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- The marker prevents repeated imports from bringing back deleted demo records.
START TRANSACTION;
SET @fresh = (SELECT COUNT(*) = 0 FROM installation);
SET @demo = '$2y$12$2ovTTsO/iY13lzs13i6UF.QDGuSP7XuU8jHIudz7yQ6pewDQaVrgu';
INSERT INTO users(id,fullname,email,phone,password_hash,role,status,employee_id,details)
 SELECT 1,'Asha Rahman','admin@curtain.test','01700000001',@demo,'admin','Active','ADM01','{}' WHERE @fresh
 UNION ALL SELECT 2,'Farhan Ali','manager@curtain.test','01700000002',@demo,'manager','Active','MGR02','{}' WHERE @fresh
 UNION ALL SELECT 3,'Nila Khan','seller@curtain.test','01700000003',@demo,'seller','Active','SL03','{}' WHERE @fresh
 UNION ALL SELECT 4,'Samir Hasan','customer@curtain.test','01700000004',@demo,'customer','Active',NULL,'{}' WHERE @fresh;
INSERT INTO categories SELECT 1,'Blackout','Blocks direct light for restful bedrooms.' WHERE @fresh
 UNION ALL SELECT 2,'Sheer','Soft, light-filtering panels.' WHERE @fresh
 UNION ALL SELECT 3,'Thermal','Insulated curtains for sunny rooms.' WHERE @fresh
 UNION ALL SELECT 4,'Decorative','Patterned fabrics for living areas.' WHERE @fresh;
INSERT INTO suppliers SELECT 1,'Bengal Looms','01800000001','Narayanganj' WHERE @fresh
 UNION ALL SELECT 2,'Dhaka Textiles','01800000002','Mirpur, Dhaka' WHERE @fresh;
INSERT INTO products SELECT 1,'Dusk Velvet',1,1,'Forest green',2450,18 WHERE @fresh
 UNION ALL SELECT 2,'Cloud Voile',2,2,'Ivory',1150,32 WHERE @fresh
 UNION ALL SELECT 3,'Sundown Linen',3,1,'Rust',1900,12 WHERE @fresh
 UNION ALL SELECT 4,'Meadow Jacquard',4,2,'Sage',2100,5 WHERE @fresh
 UNION ALL SELECT 5,'Midnight Twill',1,2,'Navy',2250,14 WHERE @fresh
 UNION ALL SELECT 6,'Pearl Muslin',2,1,'Sand',950,26 WHERE @fresh;
INSERT INTO addresses SELECT 1,4,'Home','01700000004','House 22, Road 7, Banani, Dhaka' WHERE @fresh;
INSERT INTO clients SELECT 1,3,'Arif Karim','01900000005','Uttara, Dhaka' WHERE @fresh;
-- The listed stock is already net of the demo transactions below.
INSERT INTO sales (seller_id,client_id,product_id,quantity,unit_price,payment)
 SELECT 3,1,2,2,1150,'Cash' WHERE @fresh;
INSERT INTO orders (customer_id,address_id,product_id,quantity,unit_price,delivery,phone)
 SELECT 4,1,1,2,2450,'House 22, Road 7, Banani, Dhaka','01700000004' WHERE @fresh;
INSERT INTO installation(id) SELECT 1 WHERE @fresh;
COMMIT;
