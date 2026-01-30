Migration: Move existing menu images into assets/upload/menu/

Overview
- New code stores menu images in `assets/upload/menu/`.
- Existing menu image filenames (stored in DB `menu.picture`) may still be in `assets/upload/`.
- Use the migration controller to move matching files into the new `menu` subfolder.

How to run (local XAMPP)
1. Start Apache and MySQL in XAMPP.
2. Login to the application as admin in your browser.
3. Visit the migration endpoint (must be logged-in as admin):

   http://localhost/cafe/cafe_pos/index.php/admin/migrate/menu_images

4. The controller responds with JSON containing:
   - `moved`: number of files moved
   - `skipped`: files found but already present in destination
   - `errors`: any move failures

Notes & Safety
- The script only moves files that are referenced in the `menu.picture` column.
- It skips the `gallery` folder and non-file entries.
- No DB changes are required because database stores only filenames (not paths).
- Review `assets/upload/` after migration; you can remove orphaned files manually.

If you'd like, I can:
- Add a protected CLI script variant so you can run migration offline without logging in.
- Add a migration that updates DB entries (if you want to store a path prefix).
