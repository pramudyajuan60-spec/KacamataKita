# KacamataKita

Project Pemrograman Berbasis Web: toko online kacamata PHP native + MySQLi,
Bootstrap, dan jQuery AJAX. Ada halaman toko, keranjang, checkout
COD/Credit Card, dan admin untuk mengelola produk serta pesanan.

## Menjalankan di XAMPP

1. Start Apache dan MySQL di XAMPP Control Panel.
2. Taruh folder project ini di `C:\xampp\htdocs\KacamataKita`.
3. Buka `localhost/phpmyadmin`, klik Import, pilih `KacamataKita.sql`, klik Go.
   Database `kacamatakita` beserta tabel `user`, `product`, `orders`, dan
   `order_items` + 12 produk contoh dibuat otomatis.
   Import cukup sekali. Hati-hati: import ulang akan menghapus database
   `kacamatakita` dan membuat ulang dari awal, jadi data yang sudah diubah hilang.
4. Buka `localhost/KacamataKita` di browser.
5. Login admin: klik ikon orang di navbar, atau buka
   `localhost/KacamataKita/login.php`.
   - Username: `admin`
   - Password: `admin123`

## Fitur Toko

- Hero dengan kartu produk terlaris dari database, kategori
  MAN / WOMAN / SUNGLASSES, Best Sellers, Flash Sale countdown.
- Produk dibaca langsung dari database. Tambah produk di admin,
  halaman depan langsung berubah.
- Search produk, klik kategori, dan View All Products tanpa reload
  halaman (jQuery AJAX).
- Card Best Sellers sama persis dengan card kategori; deskripsi produk
  muncul di pop-up detail saat tombol keranjang diklik.
- Tombol Dark/Light, jam digital, keranjang, wishlist.
- Checkout COD/Credit Card, pesanan otomatis masuk ke admin.
- Footer Hubungi kami: WhatsApp, Instagram, dan telepon.

## Fitur Admin

- Dashboard: total produk, kategori, stok, terjual, produk terbaru.
- Product: Tambah, Edit, Hapus produk + upload gambar.
  Search dan pagination jalan tanpa reload halaman (jQuery AJAX).
- Notifikasi Pemesanan: lihat pesanan masuk dan ubah statusnya.
- Edit Profil: ganti nama, email, foto profil, dan password.
- Logout.

## Peta Materi

| Pertemuan | Materi | Di project ini |
|---|---|---|
| 1 | Pengenalan web | client-server, HTTP, localhost XAMPP |
| 2 | HTML Dasar | link, image, list, div/span |
| 3 | HTML Lanjutan | table admin, form login/product/profil, semantic HTML5 |
| 4 | CSS Dasar | style.css external, selector, box model, position sticky |
| 5 | CSS Lanjutan | Flexbox, media query responsif |
| 6 | Bootstrap | grid, card, navbar, badge, utilities, Bootstrap Icons |
| 7 | JavaScript | DOM, event, theme switcher Dark/Light, jam digital, countdown |
| 8 | PHP Dasar | variabel, operator, kondisi, perulangan, fungsi, superglobal |
| 9 | PHP dan MySQL | koneksi.php, SELECT, prepared statement, md5, session |
| 10-11 | CRUD | INSERT, UPDATE, DELETE product + upload/unlink gambar |
| 12 | jQuery AJAX | search product, filter kategori, pagination tanpa reload |

## Catatan

- Bootstrap, Bootstrap Icons, dan jQuery memakai CDN, jadi perlu internet
  untuk tampilan penuh. PHP dan database jalan lokal di XAMPP.
- Gambar upload tersimpan di folder `img`, maksimal 2 MB,
  format JPG/PNG/WEBP.
