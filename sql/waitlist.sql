CREATE DATABASE hirfa_waitlist CHARACTER SET utf8mb4;
USE hirfa_waitlist;
CREATE TABLE waitlist (
  id INT AUTO_INCREMENT PRIMARY KEY,          -- also the queue position
  name VARCHAR(100) NOT NULL,
  email VARCHAR(254) NOT NULL UNIQUE,
  role ENUM('business_owner','freelancer','engineer','researcher','student','creative') NOT NULL,
  city VARCHAR(80) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);
