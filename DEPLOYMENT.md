# MYCTTL Website Deployment Guide for cPanel

## What is included
This website is a static front-end site with a PHP-based admin panel.

Files to upload:
- index.html
- Blog.html
- admin.html
- .htaccess
- assets/
- api/
- database.sql

## Recommended upload method
Use either:
- cPanel File Manager, or
- an FTP client such as FileZilla

## Option A: Upload to your main domain root
If you want the site to open at:
- https://yourdomain.com

Upload the contents of this project folder directly into the public_html folder in cPanel.

## Option B: Upload to a subfolder
If you want the site to open at:
- https://yourdomain.com/mycttl-site-with-admin

Upload the whole project folder into public_html.

## Step-by-step cPanel upload instructions
1. Log in to your cPanel account.
2. Open File Manager.
3. Go to public_html.
4. If you want the site at the root domain, upload all project files directly into public_html.
5. If you want it in a subfolder, create a folder such as mycttl-site-with-admin inside public_html and upload everything there.
6. Wait for the upload to finish.
7. Open your browser and visit:
   - https://yourdomain.com/
   - or https://yourdomain.com/mycttl-site-with-admin/

## Database setup for the admin panel
The admin panel uses PHP and MySQL.

### 1. Create the database
1. In cPanel, open MySQL Database Wizard.
2. Create a database, for example: mycttl_db
3. Create a database user.
4. Add the user to the database and grant all privileges.

### 2. Import the SQL file
1. Open phpMyAdmin from cPanel.
2. Select the database you created.
3. Click Import.
4. Choose database.sql from your local project folder.
5. Click Go to import.

### 3. Update database settings
Edit the file api/config.php and change:
- DB_HOST to localhost
- DB_NAME to your database name
- DB_USER to your database username
- DB_PASS to your database password

Example:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'mycttl_db');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

### 4. Secure the admin login
In api/config.php, change:
- ADMIN_USER if you want
- ADMIN_PASS to a strong password

## Important notes
- Make sure your hosting plan supports PHP and MySQL.
- The admin page will work only after the database is created and configured.
- If your site shows missing images or broken styles, check that the files were uploaded completely and that the paths are correct.
- If you are using a domain root installation, the site should open from index.html automatically.

## After deployment
Open:
- https://yourdomain.com/ for the public website
- https://yourdomain.com/admin.html for the admin panel

If you upload to a subfolder, use:
- https://yourdomain.com/mycttl-site-with-admin/admin.html
