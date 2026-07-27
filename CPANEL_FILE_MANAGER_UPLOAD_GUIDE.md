# cPanel File Manager Upload Sequence for MYCTTL Website

Use this guide if you want to upload the website manually through cPanel File Manager.

## Option 1: Upload to the main domain root
Use this if you want the site to open at:
- https://yourdomain.com/

### Step-by-step
1. Log in to your cPanel account.
2. Open File Manager.
3. Go to the public_html folder.
4. If you already have files there, make sure you are not overwriting anything important.
5. Click Upload.
6. Choose the project files from your computer.
7. Upload the following items:
   - index.html
   - Blog.html
   - admin.html
   - .htaccess
   - assets/
   - api/
   - database.sql
8. After the upload finishes, click Close.
9. Open your browser and visit:
   - https://yourdomain.com/
   - https://yourdomain.com/admin.html

## Option 2: Upload to a subfolder
Use this if you want the site to open at:
- https://yourdomain.com/mycttl-site-with-admin/

### Step-by-step
1. Log in to cPanel.
2. Open File Manager.
3. Go to public_html.
4. Click + Folder.
5. Create a folder named:
   - mycttl-site-with-admin
6. Open that new folder.
7. Click Upload.
8. Upload all project files into that folder.
9. After upload finishes, click Close.
10. Open your browser and visit:
    - https://yourdomain.com/mycttl-site-with-admin/
    - https://yourdomain.com/mycttl-site-with-admin/admin.html

## Best practice for uploading
If your project has many files, upload the folder as a compressed ZIP first:
1. Zip the website folder on your computer.
2. Upload the ZIP file to public_html.
3. In File Manager, right-click the ZIP file and choose Extract.
4. After extraction, remove the ZIP file if you want.

## Important note
If you upload the site to a subfolder, the links inside the site should still work because the project was adjusted to use relative paths.

## After upload, check these things
- The homepage loads without errors
- Images appear correctly
- The admin page opens
- The blog page opens

## If something does not work
Check these common issues:
- The assets folder did not upload completely
- The database is not yet created
- The PHP config file still has placeholder values
- The domain is not pointing to the correct hosting account

## Recommended folder structure on the server
If you upload to the root domain, the structure should look like this:
- public_html/index.html
- public_html/Blog.html
- public_html/admin.html
- public_html/assets/
- public_html/api/
- public_html/database.sql

If you upload to a subfolder, the structure should look like this:
- public_html/mycttl-site-with-admin/index.html
- public_html/mycttl-site-with-admin/Blog.html
- public_html/mycttl-site-with-admin/admin.html
- public_html/mycttl-site-with-admin/assets/
- public_html/mycttl-site-with-admin/api/
- public_html/mycttl-site-with-admin/database.sql
