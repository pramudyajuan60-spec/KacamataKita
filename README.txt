KacamataKita - Project Pemrograman Berbasis Web
============================================

CARA MENJALANKAN DI XAMPP
1. Start Apache dan MySQL di XAMPP Control Panel.
2. Extract folder novatrend ke C:\xampp\htdocs\novatrend
3. Buka localhost/phpmyadmin, klik Import, pilih file novatrend.sql, klik Go.
   Database novatrend + tabel user dan product + 12 product contoh otomatis dibuat.
   Import cukup sekali. Import ulang akan menambah product contoh lagi.
4. Buka localhost/novatrend di browser.
5. Login admin: klik ikon orang di navbar, atau buka localhost/novatrend/login.php
   Username: admin
   Password: admin123

FITUR ADMIN
- Dashboard: total product, kategori, stok, terjual, product terbaru.
- Product: Tambah, Edit, Hapus product + upload gambar.
  Search dan pagination jalan tanpa reload halaman (jQuery AJAX).
- Edit Profil: ganti nama, email, foto profil, dan password.
- Logout.

FITUR TOKO
- Hero, kategori, New Arrivals, Best Sellers, Flash Sale countdown.
- Product dibaca langsung dari database. Tambah product di admin,
  halaman depan langsung berubah.
- Search product dan klik kategori tanpa reload (jQuery AJAX).
- Tombol Dark/Light, jam digital, keranjang, wishlist.

PETA MATERI
1  Pengenalan web      : client-server, HTTP, localhost XAMPP
2  HTML Dasar          : link, image, list, div/span
3  HTML Lanjutan       : table admin, form login/product/profil, semantic HTML5
4  CSS Dasar           : style.css external, selector, box model, position sticky
5  CSS Lanjutan        : Flexbox, media query responsif
6  Bootstrap           : grid, card, navbar, badge, utilities, Bootstrap Icons
7  JavaScript          : DOM, event, theme switcher Dark/Light, jam digital, countdown
8  PHP Dasar           : variabel, operator, kondisi, perulangan, fungsi, superglobal
9  PHP dan MySQL       : koneksi.php, SELECT, prepared statement, md5, session
10-11 CRUD             : INSERT, UPDATE, DELETE product + upload/unlink gambar
12 jQuery AJAX         : search product, filter kategori, pagination tanpa reload

CATATAN
- Bootstrap, Bootstrap Icons, dan jQuery memakai CDN, jadi perlu internet
  untuk tampilan penuh. PHP dan database jalan lokal di XAMPP.
- Gambar upload tersimpan di folder img, maksimal 2 MB, format JPG/PNG/WEBP.
