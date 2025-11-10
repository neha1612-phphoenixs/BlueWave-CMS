# BlueWave CMS - Setup Guide

## Quick Setup Steps

### 1. Move Project to Web Server Directory

**For XAMPP:**
- Copy the entire `CMS` folder to: `C:\xampp\htdocs\CMS`
- Access at: `http://localhost/CMS`

**For WAMP:**
- Copy the entire `CMS` folder to: `C:\wamp64\www\CMS`
- Access at: `http://localhost/CMS`

**For MAMP (Windows):**
- Copy the entire `CMS` folder to: `C:\MAMP\htdocs\CMS`
- Access at: `http://localhost:8888/CMS`

### 2. Start Your Web Server

**XAMPP:**
- Open XAMPP Control Panel
- Start **Apache** and **MySQL** services

**WAMP:**
- Click WAMP icon in system tray
- Click "Start All Services"

**MAMP:**
- Open MAMP
- Click "Start Servers"

### 3. Import Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "Import" tab
3. Select `database.sql` file
4. Click "Go"

### 4. Update Database Configuration

Edit `config.php` if your MySQL credentials are different:
- Default: `root` with no password
- If you have a password, update `DB_PASS` in `config.php`

### 5. Access the Website

**Homepage:** `http://localhost/CMS` or `http://localhost/CMS/index.php`

**Admin Panel:** `http://localhost/CMS/admin/login.php`
- Username: `superadmin`
- Password: `Admin@123`

## Troubleshooting

### "404 Not Found" Error
- ✅ Make sure Apache is running
- ✅ Check project is in `htdocs` or `www` folder
- ✅ Verify folder name matches URL (case-sensitive)
- ✅ Try: `http://localhost/CMS/index.php`

### "Database connection failed"
- ✅ Make sure MySQL is running
- ✅ Check database name is `cms_db`
- ✅ Verify username/password in `config.php`
- ✅ Import `database.sql` in phpMyAdmin

### "Permission denied" for uploads
- ✅ Check `uploads` folder exists
- ✅ Set folder permissions to 755 (or writable)

### PHP Errors
- ✅ Check PHP version (7.4+ recommended)
- ✅ Enable error reporting in `php.ini` for debugging

## Alternative: Use PHP Built-in Server (Development Only)

If you don't have XAMPP/WAMP installed:

1. Open Command Prompt in the CMS folder
2. Run: `php -S localhost:8000`
3. Access: `http://localhost:8000`

**Note:** This won't work with MySQL unless you have MySQL running separately.

