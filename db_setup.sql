-- Database Setup Script for Campus Lost Property Management System
-- Database name: campus_lost_found

CREATE DATABASE IF NOT EXISTS `campus_lost_found` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `campus_lost_found`;

-- 1. Create students table
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Create lost_items table
CREATE TABLE IF NOT EXISTS `lost_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `item_name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `date_lost` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Create found_items table
CREATE TABLE IF NOT EXISTS `found_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `item_name` VARCHAR(255) NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `description` TEXT NOT NULL,
  `location` VARCHAR(255) NOT NULL,
  `date_found` DATE NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `status` VARCHAR(50) DEFAULT 'Available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Insert a default student for sample testing (password is 'password123')
INSERT INTO `students` (`id`, `name`, `email`, `password`) 
VALUES (1, 'abhiram', 'abhiram@gmail.com', '$2y$10$K/Ssn4jQfH29pP9385.LpOS4zN0xG7m3Tz/dKkK71i3i98o8n2h7G')
ON DUPLICATE KEY UPDATE `name`='abhiram';

-- 5. Insert sample lost property reports
INSERT INTO `lost_items` (`id`, `student_id`, `item_name`, `category`, `description`, `location`, `date_lost`) 
VALUES 
(1, 1, 'Brown Leather Wallet', 'Wallet', 'A brown leather bifold wallet containing my student ID card and driver\'s license.', 'Library Study Room 3', '2026-07-15'),
(2, 1, 'Pink iPhone 15', 'Mobile Phone', 'Pink iPhone 15 with a transparent silicon cover and a small scratch on the bottom speaker.', 'Volleyball Court', '2026-07-13')
ON DUPLICATE KEY UPDATE `item_name`=VALUES(`item_name`);

-- 6. Insert sample found properties
INSERT INTO `found_items` (`id`, `item_name`, `category`, `description`, `location`, `date_found`, `image`, `status`) 
VALUES 
(5, 'Brown Leather Wallet', 'Wallet', 'Found a brown leather bifold wallet on a desk. Contains student ID card.', 'Library Block A', '2026-07-16', 'sample_wallet.png', 'Available'),
(6, 'Pink iPhone 15', 'Mobile Phone', 'Found a pink iPhone 15 on the bench next to the court. It is switched on but locked.', 'Volleyball Court', '2026-07-14', 'sample_iphone.png', 'Available')
ON DUPLICATE KEY UPDATE `item_name`=VALUES(`item_name`);

