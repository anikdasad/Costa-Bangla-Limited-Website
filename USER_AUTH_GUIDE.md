# User & Admin Authentication System

## ✅ Complete Authentication System Setup

Your website now has a full authentication system with Admin and User login/registration.

---

## 🔐 Admin Login
- **URL:** `http://localhost/cbl_site/index.php/admin/login` (or `/admin/login.php`)
- **Default Credentials:**
  - Email: `admin@demo.com`
  - Password: `Admin@12345`
- **Dashboard:** Full content management system after login

⚠️ **IMPORTANT:** Change the default password immediately after first login!

---

## 👤 User Registration & Login

### 1. User Registration
- **URL:** `http://localhost/cbl_site/index.php/user/register`
- **Fields Required:**
  - Full Name
  - Email Address
  - Password (min 6 characters)
  - Confirm Password
- **Features:**
  - Email validation
  - Password strength requirement
  - Duplicate email prevention
  - Beautiful registration form

### 2. User Login
- **URL:** `http://localhost/cbl_site/index.php/user/login`
- **Features:**
  - Email & password authentication
  - Rate limiting (10 attempts per 10 minutes)
  - Error messages for invalid credentials
  - Link to registration page
  - Link back to home

### 3. User Dashboard
- **URL:** `http://localhost/cbl_site/index.php/user/dashboard` (requires login)
- **Features:**
  - View profile information
  - Change password
  - Logout button
  - Account status badge

---

## 🔘 Navigation Bar Changes

The navbar now includes a smart **Login** dropdown that shows:

### If User is NOT Logged In:
```
🔐 Login ▼
├─ 👨‍💼 Admin Login
├─ 👤 User Login
└─ 📝 Sign Up
```

### If User IS Logged In:
```
👤 [User Name] ▼
├─ Dashboard
└─ Logout
```

---

## 📍 All User Routes

| Route | Method | Purpose |
|-------|--------|---------|
| `/user/login` | GET | Display login form |
| `/user/login` | POST | Process login |
| `/user/register` | GET | Display registration form |
| `/user/register` | POST | Process registration |
| `/user/dashboard` | GET | User profile & settings |
| `/user/dashboard` | POST | Update password |
| `/user/logout` | GET | Logout & redirect |

---

## 🔒 Security Features

✅ **Password Hashing:** Uses bcrypt for secure password storage  
✅ **Rate Limiting:** 10 attempts per 10 minutes  
✅ **CSRF Protection:** All forms have CSRF tokens  
✅ **Session Management:** Secure session-based authentication  
✅ **Input Validation:** All inputs validated and sanitized  
✅ **Email Validation:** Proper email format checking  

---

## 📝 Test the System

### 1. Register a New User
1. Go to `/user/register`
2. Fill in: Name, Email, Password, Confirm Password
3. Click "Create Account"
4. Redirects to login page with success message

### 2. Login as User
1. Go to `/user/login`
2. Enter your registered email and password
3. Click "Sign In"
4. Redirects to user dashboard

### 3. Change Password
1. In user dashboard, scroll to "Change Password" section
2. Enter current password and new password
3. Click "Update Password"
4. See success message

### 4. Logout
1. Click "Logout" button in dashboard or navbar dropdown
2. Redirected to home page with logout message
3. Login dropdown reappears in navbar

---

## 🛠️ Admin Access

For admin features, use:
- Email: `admin@demo.com`
- Password: `Admin@12345`

Admin can:
- ✅ Manage Services
- ✅ Manage Clients  
- ✅ Manage Blog Posts
- ✅ Manage Users
- ✅ View Contact Messages
- ✅ Change Site Settings

---

## 📱 Responsive Design

- ✅ Mobile-friendly login/registration forms
- ✅ Responsive dashboard layout
- ✅ Mobile navbar with proper dropdown menus
- ✅ Touch-friendly buttons and forms

---

## 🎨 Styling

- Beautiful gradient backgrounds (purple/blue theme)
- Smooth transitions and hover effects
- Bootstrap 5.3.3 for responsive layout
- Dark mode support for all forms

---

## ⚠️ Important Notes

1. **Change Admin Password:** Edit in `/admin/users.php` or database
2. **Database:** All user data stored in `users` table
3. **Session Timeout:** Configured in PHP default (24 minutes)
4. **Email Verification:** Not implemented (can be added later)
5. **Password Reset:** Not implemented (can be added later)

---

## 🚀 Next Steps (Optional Enhancements)

- Add email verification for new accounts
- Add password reset functionality
- Add user profile photo upload
- Add email notifications
- Add 2FA (Two-Factor Authentication)
- Add social login (Google, Facebook)

---

**Need Help?** All authentication code is in:
- `/index.php` - Routes and handlers
- `/views/pages/user_*.php` - UI pages
- `/views/partials/nav.php` - Navigation bar
- `/database/schema.sql` - Database structure

Last Updated: 2026-01-28
