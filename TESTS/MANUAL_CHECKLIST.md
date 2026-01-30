Manual test checklist — Cafe POS (Menu & Gallery)

Prerequisites:
- Apache & MySQL running (XAMPP).
- Database `cafe_pos` populated (tables exist).
- Admin account exists and can login.

Menu (Food & Drink)
1. Login to admin and go to Menu (admin/menu).
2. Click Add (Input) and fill form with kode_menu, nama_menu, harga, deskripsi.
   - Try without an image (should succeed, use default image).
   - Try with an invalid file (e.g., .txt) — client-side alert should block upload.
   - Try with an image > 2MB — client-side alert should block upload.
3. Submit valid image (jpg/png/gif) under 2MB.
   - Confirm success alert and the new item appears in list.
   - Confirm image file is saved in `assets/upload/menu/`.
4. Click Edit on an item. Change code (`kode_menu`) and other fields.
   - If kode_menu collides, the duplicate alert should show and form keeps entered values.
   - If you upload a new image, save and confirm the old image file in `assets/upload/menu/` is removed and the new one is present.
5. Delete a menu item; confirm DB row removed and image file deleted.
6. Verify frontend (user/menu) shows the image (falls back correctly if file was in old location).

Gallery
1. Admin → Gallery.
2. Click Choose file and select a supported image (<2MB): jpg/png/gif.
   - If invalid type or size >2MB, client-side warning is shown.
3. Submit — confirm JSON responses handled and success message appears.
4. Confirm gallery table shows new row and image is present under `assets/upload/gallery/`.
5. Click Delete on a gallery row — confirm both DB row and file removed.

Extra
- Test Transaksi modal images display correctly (works for both old top-level uploads and new menu folder).
- Check admin flash messages (success/fail/save_error) produce clear alerts.
- Inspect Apache & PHP error logs for runtime errors while testing.

Notes:
- New uploads for Menu go to `assets/upload/menu/`.
- Old menu images remain in `assets/upload/` and views will fall back to them if the menu/ copy is missing.
- If you want a migration script to move existing menu image files into `assets/upload/menu/` and update DB, I can add one.
