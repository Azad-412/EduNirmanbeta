-- EduNirmanbeta database schema
-- Create database (optional if you already created it in phpMyAdmin)
CREATE DATABASE IF NOT EXISTS edunirmanbeta
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE edunirmanbeta;

-- Users table
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Progress table
CREATE TABLE IF NOT EXISTS progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  module_name ENUM('reading','listening','speaking','writing') NOT NULL,
  video_complete TINYINT(1) NOT NULL DEFAULT 0,
  pdf_complete TINYINT(1) NOT NULL DEFAULT 0,
  demo_exam_complete TINYINT(1) NOT NULL DEFAULT 0,
  final_exam_complete TINYINT(1) NOT NULL DEFAULT 0,
  UNIQUE KEY uniq_user_module (user_id, module_name),
  CONSTRAINT fk_progress_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

