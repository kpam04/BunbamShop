CREATE DATABASE IF NOT EXISTS `bunbam_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bunbam_db`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `house_number` VARCHAR(50) DEFAULT NULL,
  `alley` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `role` ENUM('user', 'admin') DEFAULT 'user',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Products Table
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Orders Table
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `pickup_date` VARCHAR(50) NOT NULL,
  `pickup_time` VARCHAR(50) NOT NULL,
  `status` VARCHAR(50) DEFAULT 'กำลังเตรียม',
  `completed` TINYINT(1) DEFAULT 0,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Order Items Table
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- SEED DATA: Default Admin Account & Sample Bakery Products
-- ========================================================

-- Insert Default Admin Account (Username: admin, Password: 123456)
INSERT INTO `users` (`email`, `username`, `password`, `role`) 
VALUES ('admin@bunbam.com', 'admin', '$2y$10$eE08NSt1wW49FkE9Fj.X8eN5n.o4F8P6.aZ8Q08a9X0w.6uY0q/uG', 'admin')
ON DUPLICATE KEY UPDATE `role` = 'admin';

-- Insert Sample Bakery Products
INSERT INTO `products` (`name`, `price`, `image`) VALUES
('Baguette (ขนมปังฝรั่งเศส)', 45.00, '1774602145_baguette.jpg'),
('Almond Bread (ขนมปังอัลมอนด์)', 55.00, 'Almond.png'),
('Shiopang (ชิโอปัง ขนมปังเกลือ)', 35.00, 'Shiopang.jpg'),
('Bakerpang (เบเกอร์ปัง)', 40.00, 'Bakerpang.jpg'),
('Curry Puff (กะหรี่ปั๊บ)', 30.00, 'Kerrypup.png'),
('Oat Bread (ขนมปังข้าวโอ๊ต)', 50.00, 'Kawoat.png');
