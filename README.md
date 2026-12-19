# KacamataKita

Project Pemrograman Berbasis Web: toko online PHP native + MySQLi,
Bootstrap, dan jQuery AJAX. Ada halaman toko, keranjang, checkout
COD/Credit Card, dan admin untuk mengelola produk serta pesanan.

## Menjalankan di XAMPP

1. Start Apache dan MySQL di XAMPP Control Panel.
2. Taruh folder project ini di `C:\xampp\htdocs\KacamataKita`.
3. Buka `localhost/phpmyadmin`, klik Import, pilih `KacamataKita.sql`, klik Go.
   Database `kacamatakita` beserta tabel dan produk contoh dibuat otomatis.
   Import cukup sekali, import ulang menghapus data yang sudah ada.
4. Buka `localhost/KacamataKita` di browser.
5. Login admin lewat ikon orang di navbar atau `localhost/KacamataKita/login.php`.
   Akun admin contoh ada di `README.txt`.

Bootstrap, Bootstrap Icons, dan jQuery memakai CDN, jadi perlu internet
untuk tampilan penuh.
