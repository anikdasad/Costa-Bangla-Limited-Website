# XAMPP Quick Run (No .env / No .htaccess)

## 1) Put the project into XAMPP
- Copy this project folder into:
  `C:\xampp\htdocs\`

Example:
`C:\xampp\htdocs\cbl_site\`

## 2) Start Apache + MySQL
Open **XAMPP Control Panel** → Start **Apache** and **MySQL**.

## 3) Create DB + Import schema
1. Go to: `http://localhost/phpmyadmin`
2. Create a database named: **`cbl_site`**
3. Import:
   `database/schema.sql`

> Note: DB defaults are already set for XAMPP (`root` user, empty password).
> If you want a different DB name, edit: `app/bootstrap.php`.

## 4) Open in browser
Because we removed rewrite, open pages like this:

- Website: `http://localhost/cbl_site/index.php`
- About: `http://localhost/cbl_site/index.php/about`
- Services: `http://localhost/cbl_site/index.php/services`
- Admin: `http://localhost/cbl_site/admin/login.php`

### Default Admin Login
- Email: `admin@demo.com`
- Password: `Admin@12345`

## Troubleshooting
- **DB error?** Confirm you created DB `cbl_site` and imported `database/schema.sql`.
- **Page not found?** Use the `/index.php/...` URLs (example above).
