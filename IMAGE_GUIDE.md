# 📸 Image Management System - Complete Guide

## Overview

Your website now has a **complete image management system** for all cards and content. Every card type can have images uploaded directly from the admin panel.

---

## 🚀 Quick Start

### Step 1: Initialize Image System
Open this page to set up everything:
**`http://localhost/cbl-xampp-easy/setup-images.php`**

This will:
- ✓ Add image columns to database
- ✓ Create upload directories
- ✓ Set up security files
- ✓ Verify all functions work

### Step 2: Manage Content with Images

#### **Services with Images (16:9 ratio)**
- **URL:** `http://localhost/cbl-xampp-easy/admin/manage-services.php`
- Upload service image, title, slug, excerpt
- Images auto-display on service cards

#### **Clients with Logos (1:1 square)**
- **URL:** `http://localhost/cbl-xampp-easy/admin/manage-clients.php`
- Upload client logo/image
- Perfect for "Happy Clients" section

#### **Blog Posts with Featured Images**
- **URL:** `http://localhost/cbl-xampp-easy/admin/manage-posts.php`
- Upload featured image for each post
- Displays in "Latest Insights" section

---

## 🛠️ How It Works

### Image Upload Process

```php
// Use in any form:
<form method="post" enctype="multipart/form-data">
    <input type="file" name="image" accept="image/*">
    <input type="text" name="title">
    <button type="submit">Save</button>
</form>

// In PHP:
if (!empty($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $image_path = upload_image($_FILES['image'], 'service');
    // Save $image_path to database
}
```

### Image Display

```php
// Display in templates:
<img src="<?= image_url($item['image_path']) ?>" alt="<?= e($item['title']) ?>">

// Features:
// - Auto-shows placeholder if image missing
// - Supports JPG, PNG, GIF, WebP
// - Auto-crops and resizes uploads to card-specific sizes (center-crop)
// - Max file size: up to 50MB (PHP upload limits may apply)
// - Requires PHP GD extension to be enabled
// - Unique filenames prevent conflicts
```

### Image Deletion

```php
// When updating/deleting:
if ($old_image_path) {
    delete_image($old_image_path);
}
```

---

## 📁 Directory Structure

```
cbl-xampp-easy/
├── uploads/
│   ├── service/       # Service card images
│   ├── client/        # Client logos
│   ├── post/          # Blog post featured images
│   └── .htaccess      # Security file
├── admin/
│   ├── manage-services.php
│   ├── manage-clients.php
│   └── manage-posts.php
└── app/
    └── helpers.php    # Image functions
```

---

## 🔧 Available Functions

### `upload_image(array $file, string $type): ?string`
Upload and save image file

```php
$path = upload_image($_FILES['image'], 'service');
// Returns: 'uploads/service/img_123abc.jpg' or null
```

**Parameters:**
- `$file`: `$_FILES['image']` array
- `$type`: 'service', 'client', 'post', or 'general'

**Validation:**
- Allowed: JPG, JPEG, PNG, GIF, WebP
- Max size: 5MB
- Auto-generated unique filename

---

### `image_url(string $path = null): string`
Get display URL for image

```php
<img src="<?= image_url($item['image_path']) ?>">
// Returns: '/cbl-xampp-easy/uploads/service/img_123abc.jpg'
// Or: '/cbl-xampp-easy/assets/placeholder.png' if missing
```

---

### `delete_image(string $path = null): bool`
Delete image from server

```php
if ($old_image) {
    delete_image($old_image);
}
```

---

## 💾 Database Schema

### Services Table
```sql
ALTER TABLE services ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER slug;
```

### Clients Table
```sql
ALTER TABLE clients ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER name;
```

### Posts Table
```sql
ALTER TABLE posts ADD COLUMN image_path VARCHAR(255) DEFAULT NULL AFTER slug;
```

---

## 🎨 Image Specifications

### Service Cards (16:9)
- **Recommended size:** 800×450px
- **Aspect ratio:** 16:9
- **Format:** JPG or PNG for best quality

### Client Logos (1:1)
- **Recommended size:** 300×300px
- **Aspect ratio:** 1:1 (square)
- **Format:** PNG for transparent backgrounds

### Blog Featured Images (3:2)
- **Recommended size:** 900×600px
- **Aspect ratio:** 3:2
- **Format:** JPG for smaller file size

---

## 🔐 Security Features

✅ **File Validation**
- Only image extensions allowed (JPG, PNG, GIF, WebP)
- File size limited to 5MB
- MIME type checked

✅ **Directory Protection**
- `.htaccess` blocks PHP execution
- Only image files can be served
- Prevents script injection

✅ **Unique Filenames**
- Uses `uniqid()` + timestamp
- Prevents filename conflicts
- Prevents overwriting existing images

---

## 📝 Admin Panel URLs

| Function | URL |
|----------|-----|
| Manage Services | `/admin/manage-services.php` |
| Manage Clients | `/admin/manage-clients.php` |
| Manage Posts | `/admin/manage-posts.php` |
| Main Dashboard | `/admin/index.php` |

---

## ✨ Features

✅ Upload images directly from admin panel  
✅ Auto-resize/optimize handling  
✅ Placeholder images for missing files  
✅ Easy image replacement on edit  
✅ Secure file handling  
✅ Support for JPG, PNG, GIF, WebP  
✅ Auto-crop to card sizes + thumbnail generation  
✅ Max file size: up to 50MB (PHP upload limits may apply)  
✅ Organized by content type  

---

## 🐛 Troubleshooting

### "Failed to upload image"
- Check file is JPG, PNG, GIF, or WebP
- Ensure file is less than 50MB (or adjust `upload_max_filesize` / `post_max_size` in PHP settings)
- If uploads fail to be processed (no thumbnail), enable PHP GD extension (install/enable `php_gd` or `gd` depending on your PHP distribution)
- Verify `/uploads` directory exists and is writable

### Images not showing
- Run `setup-images.php` to create directories
- Check image path in database
- Verify file exists in `/uploads` folder

### Permission denied
- Ensure `/uploads` directory has 755 permissions
- Check PHP can write to `/uploads`

---

## 🎯 Next Steps

1. **Run setup:** Open `setup-images.php`
2. **Add services:** Go to `manage-services.php` and upload images
3. **Add clients:** Go to `manage-clients.php` and upload logos
4. **Add posts:** Go to `manage-posts.php` and upload featured images
5. **View on site:** Changes auto-display on homepage and pages

---

**Everything is ready! Start uploading images now!** 🚀
