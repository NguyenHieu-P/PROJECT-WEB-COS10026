-- ----------------------------------------------------------
-- user_table.sql

-- 1. Create table (if it doesn't exist, ignore if it does)
CREATE TABLE IF NOT EXISTS `user` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
);

-- 2. Add default account for the HR: admin / admin
--    INSERT IGNORE: if admin already exists, ignore and do not throw an error.
INSERT IGNORE INTO `user` (`username`, `password`) VALUES
('admin', '123');
