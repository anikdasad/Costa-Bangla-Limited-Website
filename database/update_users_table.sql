-- Update database schema for users table
-- Run this SQL in phpMyAdmin or MySQL CLI

-- Add missing columns to users table
ALTER TABLE users 
ADD COLUMN name VARCHAR(190) DEFAULT NULL AFTER password_hash,
ADD COLUMN status ENUM('active','inactive') NOT NULL DEFAULT 'active' AFTER name,
ADD COLUMN updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER created_at;

-- Update the admin user with default data
UPDATE users SET 
  name = 'Administrator', 
  status = 'active', 
  updated_at = NOW() 
WHERE email = 'admin@demo.com';

-- Verify the update
SELECT * FROM users WHERE email = 'admin@demo.com';
