-- Add 8 more sample clients to the database
-- Run this in phpMyAdmin or via MySQL CLI

INSERT INTO clients (name, status, sort_order, created_at, updated_at) VALUES 
("Global Tech Solutions", 'published', 0, NOW(), NOW()),
("Summit Enterprises", 'published', 0, NOW(), NOW()),
("Prime Digital Agency", 'published', 0, NOW(), NOW()),
("Excellence Consulting Group", 'published', 0, NOW(), NOW()),
("Innovate Capital Partners", 'published', 0, NOW(), NOW()),
("Blue Horizon Industries", 'published', 0, NOW(), NOW()),
("Nexus Commerce Inc.", 'published', 0, NOW(), NOW()),
("Vector Business Solutions", 'published', 0, NOW(), NOW());
