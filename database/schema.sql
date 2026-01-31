CREATE TABLE IF NOT EXISTS settings (
  id INT PRIMARY KEY,
  site_name VARCHAR(190) NOT NULL,
  tagline VARCHAR(255) DEFAULT NULL,
  phone VARCHAR(80) DEFAULT NULL,
  email VARCHAR(190) DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL,
  whatsapp VARCHAR(80) DEFAULT NULL,
  facebook VARCHAR(255) DEFAULT NULL,
  linkedin VARCHAR(255) DEFAULT NULL,
  updated_at DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(190) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  slug VARCHAR(190) NOT NULL UNIQUE,
  excerpt VARCHAR(255) NOT NULL,
  content_html MEDIUMTEXT NOT NULL,
  seo_title VARCHAR(190) DEFAULT NULL,
  seo_description VARCHAR(255) DEFAULT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  sort_order INT NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(190) NOT NULL,
  slug VARCHAR(190) NOT NULL UNIQUE,
  excerpt VARCHAR(255) NOT NULL,
  content_html MEDIUMTEXT NOT NULL,
  seo_title VARCHAR(190) DEFAULT NULL,
  seo_description VARCHAR(255) DEFAULT NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  published_at DATETIME DEFAULT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contacts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(80) DEFAULT NULL,
  subject VARCHAR(190) NOT NULL,
  message TEXT NOT NULL,
  ip VARCHAR(64) DEFAULT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed settings (edit in Admin -> Settings)
INSERT INTO settings (id, site_name, tagline, phone, email, address, whatsapp, facebook, linkedin, updated_at)
VALUES (1, 'CBL Website', 'Independent Advisory & Legal Consultancy', '+880 1717-862690', 'info@example.com', 'Dhaka, Bangladesh', '+8801717862690', '', '', NOW())
ON DUPLICATE KEY UPDATE site_name=VALUES(site_name);

-- Seed default admin
-- Password: Admin@12345
INSERT INTO users (email, password_hash, name, status, created_at, updated_at)
VALUES ('admin@demo.com', '$2y$10$T6YiwueUFVQLPO6QFq4d8eE4ciA3qjLxQGzdGjo3rJ1VfJymkVlQm', 'Administrator', 'active', NOW(), NOW())
ON DUPLICATE KEY UPDATE email=email;


-- Seed services
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Income Tax", "income-tax", "Tax filing, returns, and compliance for individuals and businesses.", "<p>Tax filing, returns, and compliance for individuals and businesses.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("E-TIN", "e-tin", "E-TIN registration and updates with guidance on required documents.", "<p>E-TIN registration and updates with guidance on required documents.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Individual Tax", "individual-tax", "Personal tax planning and annual return submission support.", "<p>Personal tax planning and annual return submission support.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Expatriate Tax", "expatriate-tax", "Tax support for expatriates and foreign income considerations.", "<p>Tax support for expatriates and foreign income considerations.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Corporate Tax", "corporate-tax", "Corporate tax return and compliance advisory for companies.", "<p>Corporate tax return and compliance advisory for companies.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("TDS Management", "tds-management", "Withholding tax (TDS) calculation, filing, and reporting support.", "<p>Withholding tax (TDS) calculation, filing, and reporting support.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("eTax", "etax", "Online tax submission support and step-by-step guidance.", "<p>Online tax submission support and step-by-step guidance.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Transfer Pricing", "transfer-pricing", "Documentation and advisory aligned with regulations.", "<p>Documentation and advisory aligned with regulations.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Double Taxation", "double-taxation", "DTAA guidance to reduce double taxation exposure.", "<p>DTAA guidance to reduce double taxation exposure.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);
INSERT INTO services (title,slug,excerpt,content_html,status,sort_order,created_at,updated_at) VALUES ("Tax Planning", "tax-planning", "Strategic tax planning to optimize compliance and cost.", "<p>Strategic tax planning to optimize compliance and cost.</p><ul><li>Requirements checklist</li><li>Timeline and fees (customizable)</li><li>Delivery and after-support</li></ul>", 'published', 0, "2026-01-27 05:39:02", "2026-01-27 05:39:02") ON DUPLICATE KEY UPDATE title=VALUES(title);

-- Seed clients
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Pet Service BD Limited", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Byte Care Ltd.", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Pacific Touch Quality Limited", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Highway", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Global Tech Solutions", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Summit Enterprises", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Prime Digital Agency", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Excellence Consulting Group", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Innovate Capital Partners", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Blue Horizon Industries", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Nexus Commerce Inc.", 'published', 0, NOW(), NOW());
INSERT INTO clients (name,status,sort_order,created_at,updated_at) VALUES ("Vector Business Solutions", 'published', 0, NOW(), NOW())

-- Seed blog post
INSERT INTO posts (title,slug,excerpt,content_html,status,published_at,created_at,updated_at) VALUES ('Welcome to our new website','welcome','We launched a faster, cleaner website with an admin panel.','<p>This is a demo post. Replace it from Admin → Blog Posts.</p>','published',NOW(),NOW(),NOW());
