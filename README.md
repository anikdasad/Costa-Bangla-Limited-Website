# CBL-style Corporate Website (PHP 8 + MySQL) — Upgraded Starter

This is a clean, **dynamic corporate website** built with **core PHP (no heavy framework)** + **PDO** + a lightweight router.
It includes an **Admin Panel** to manage content (Services, Clients, Blog, Site Settings) and a **Contact Form** that stores messages.

## Features (Upgrades)
- ✅ Dynamic pages: Home, About, Services, Clients, Blog, Contact
- ✅ Admin login + CRUD (Services, Clients, Posts)
- ✅ SEO fields (meta title/description) + Open Graph
- ✅ Slugs for clean URLs (e.g., `/service/tax-planning`)
- ✅ Contact form with validation + spam protection (honeypot) + DB storage
- ✅ Security: prepared statements, password hashing, CSRF tokens, basic rate-limit for login
- ✅ Simple sitemap generator endpoint: `/sitemap.xml`
- ✅ Mobile responsive UI (Bootstrap 5 CDN)

---

## Requirements
- PHP 8.0+
- MySQL/MariaDB
- Apache (XAMPP) or any PHP web server

## Quick Setup (XAMPP)
1. Copy project to your server directory.
2. Create DB and import: `database/schema.sql`
3. Open in browser:
   - Website: `/index.php`
   - Example page: `/index.php/about`
   - Admin: `/admin/login.php`

> DB defaults are set for XAMPP (`DB_NAME=cbl_site`, `DB_USER=root`, empty password).
> If you want a different DB name, edit `app/bootstrap.php`.

### Default Admin
- Email: `admin@demo.com`
- Password: `Admin@12345`

Change it immediately in Admin → Users.

---

## cPanel Deploy
- Upload zip, extract.
- Create database + user.
- Import `database/schema.sql` in phpMyAdmin.
- Open the site via `/index.php` (or enable rewrite if you want pretty URLs).

---

## Notes
This project uses a simplified MVC. You can customize the UI in:
- `views/partials/*`
- `views/pages/*`

Admin UI files are in:
- `admin/*`

Enjoy.
