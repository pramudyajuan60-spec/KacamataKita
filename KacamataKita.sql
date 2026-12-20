DROP DATABASE IF EXISTS kacamatakita;
CREATE DATABASE kacamatakita CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kacamatakita;

CREATE TABLE user (
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    foto TEXT NOT NULL,
    PRIMARY KEY (username)
);

CREATE TABLE product (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(150) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    gambar TEXT NOT NULL,
    deskripsi TEXT NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    rating DECIMAL(2,1) NOT NULL DEFAULT 5.0,
    terjual INT NOT NULL DEFAULT 0,
    best_seller TINYINT(1) NOT NULL DEFAULT 0,
    tanggal DATETIME NOT NULL,
    username VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO user (username, password, nama, email, foto) VALUES
('admin', '0192023a7bbd73250516f069df18b500', 'Admin KacamataKita', 'admin@kacamatakita.local', 'avatar.jpg');

INSERT INTO product (nama, kategori, harga, gambar, deskripsi, stok, rating, terjual, best_seller, tanggal, username) VALUES
('Columbia C1007L Low Bridge Fit Black', 'MAN', 899000, 'columbia-c1007l-low-bridge-black.jpg', 'Warna: hitam | Ukuran frame: 57-17-145 mm | Lebar lensa: 57 mm | Tinggi lensa: 42 mm | Berat: 22 gram | Dimensi: 14,5 x 4,6 x 4,2 cm | Bahan: frame metal ringan, nose pad silikon | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 14, 4.9, 412, 1, '2026-12-19 9:00:00', 'admin'),
('Converse Square Metal Grey', 'WOMAN', 799000, 'converse-square-metal-grey.jpg', 'Warna: abu metalik dengan aksen navy | Ukuran frame: 54-17-142 mm | Lebar lensa: 54 mm | Tinggi lensa: 42 mm | Berat: 20 gram | Dimensi: 14,2 x 4,6 x 4,0 cm | Bahan: frame metal tipis | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 16, 4.8, 356, 1, '2026-12-19 10:00:00', 'admin'),
('QINA Round Metal Silver', 'WOMAN', 499000, 'qina-round-metal-silver.jpg', 'Warna: silver | Ukuran frame: 50-20-140 mm | Lebar lensa: 50 mm | Tinggi lensa: 46 mm | Berat: 16 gram | Dimensi: 14,0 x 5,0 x 4,0 cm | Bahan: frame metal ramping | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 20, 4.7, 288, 0, '2026-12-19 11:00:00', 'admin'),
('Columbia Clear Square', 'MAN', 849000, 'columbia-clear-square.jpg', 'Warna: transparan bening | Ukuran frame: 55-18-145 mm | Lebar lensa: 55 mm | Tinggi lensa: 43 mm | Berat: 24 gram | Dimensi: 14,5 x 4,7 x 4,4 cm | Bahan: frame asetat transparan | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 12, 4.8, 301, 0, '2026-12-19 12:00:00', 'admin'),
('QINA Cat Eye Brown', 'WOMAN', 549000, 'qina-cat-eye-brown.jpg', 'Warna: cokelat transparan | Ukuran frame: 53-17-142 mm | Lebar lensa: 53 mm | Tinggi lensa: 44 mm | Berat: 25 gram | Dimensi: 14,2 x 4,8 x 4,4 cm | Bahan: frame asetat | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 18, 4.8, 374, 1, '2026-12-19 13:00:00', 'admin'),
('QINA Round Smoke Grey', 'WOMAN', 529000, 'qina-round-smoke-grey.jpg', 'Warna: abu asap transparan | Ukuran frame: 52-19-143 mm | Lebar lensa: 52 mm | Tinggi lensa: 45 mm | Berat: 23 gram | Dimensi: 14,3 x 4,9 x 4,3 cm | Bahan: frame asetat | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 19, 4.7, 264, 0, '2026-12-19 14:00:00', 'admin'),
('Converse Round Black Teal', 'MAN', 829000, 'converse-round-black-teal.jpg', 'Warna: hitam dengan gagang teal | Ukuran frame: 52-20-145 mm | Lebar lensa: 52 mm | Tinggi lensa: 46 mm | Berat: 26 gram | Dimensi: 14,5 x 5,0 x 4,5 cm | Bahan: frame asetat | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 15, 4.9, 398, 1, '2026-12-19 15:00:00', 'admin'),
('Guy Laroche GL243 Black', 'MAN', 1099000, 'guy-laroche-gl243-black.jpg', 'Warna: hitam glossy | Ukuran frame: 52-19-145 mm | Lebar lensa: 52 mm | Tinggi lensa: 43 mm | Berat: 27 gram | Dimensi: 14,5 x 4,7 x 4,5 cm | Bahan: frame asetat premium | Lensa: lensa demo bening, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 10, 4.9, 441, 1, '2026-12-19 16:00:00', 'admin'),
('Solara Aviator Blue Gold', 'SUNGLASSES', 179900, 'solara-aviator-blue-gold.jpg', 'Warna: frame gold, lensa biru | Ukuran frame: 58-14-140 mm | Lebar lensa: 58 mm | Tinggi lensa: 50 mm | Berat: 24 gram | Dimensi: 14,0 x 5,4 x 4,5 cm | Bahan: frame metal gold, nose pad silikon | Lensa: lensa biru UV400 | Negara asal: China', 24, 4.8, 365, 1, '2026-12-19 17:00:00', 'admin'),
('Solara Aviator Black', 'SUNGLASSES', 169900, 'solara-aviator-black.jpg', 'Warna: hitam, lensa abu gelap | Ukuran frame: 57-16-145 mm | Lebar lensa: 57 mm | Tinggi lensa: 50 mm | Berat: 27 gram | Dimensi: 14,5 x 5,5 x 4,7 cm | Bahan: frame asetat hitam aksen gold | Lensa: lensa gelap UV400 | Negara asal: China', 28, 4.8, 320, 0, '2026-12-19 18:00:00', 'admin'),
('Solara Cat Eye Polarized Peach', 'SUNGLASSES', 199900, 'solara-cat-eye-polarized-peach.jpg', 'Warna: peach transparan, lensa cokelat | Ukuran frame: 54-18-142 mm | Lebar lensa: 54 mm | Tinggi lensa: 48 mm | Berat: 25 gram | Dimensi: 14,2 x 5,2 x 4,4 cm | Bahan: frame asetat, gagang metal gold | Lensa: lensa cokelat polarized UV400 | Negara asal: China', 20, 4.9, 298, 0, '2026-12-19 19:00:00', 'admin'),
('Solara Oval White', 'SUNGLASSES', 149900, 'solara-oval-white.jpg', 'Warna: putih tulang, lensa abu gelap | Ukuran frame: 52-20-140 mm | Lebar lensa: 52 mm | Tinggi lensa: 40 mm | Berat: 26 gram | Dimensi: 14,0 x 5,0 x 4,2 cm | Bahan: frame asetat tebal | Lensa: lensa oval UV400 | Negara asal: China', 26, 4.7, 240, 0, '2026-12-19 20:00:00', 'admin'),
('Uniqlo Wellington Yellow', 'SUNGLASSES', 499000, 'uniqlo-wellington-yellow.jpg', 'Warna: frame hitam glossy, lensa kuning | Ukuran frame: 54-20-145 mm | Lebar lensa: 54 mm | Tinggi lensa: 46 mm | Berat: 28 gram | Dimensi: 14,5 x 5,0 x 4,5 cm | Bahan: frame asetat tebal | Lensa: lensa kuning UV400, blue light reduction 25%, anti-fog | Negara asal: China', 18, 4.8, 210, 0, '2026-12-20 09:00:00', 'admin'),
('Uniqlo Persegi Oval Black', 'SUNGLASSES', 499000, 'uniqlo-persegi-oval-black.jpg', 'Warna: frame hitam glossy, lensa abu gelap | Ukuran frame: 52-19-140 mm | Lebar lensa: 52 mm | Tinggi lensa: 36 mm | Berat: 22 gram | Dimensi: 14,0 x 4,2 x 4,2 cm | Bahan: frame asetat | Lensa: lensa gelap UV400, blue light reduction 25%, anti-fog | Negara asal: China', 20, 4.7, 164, 0, '2026-12-20 10:00:00', 'admin'),
('Uniqlo Persegi Pink Gradient', 'SUNGLASSES', 499000, 'uniqlo-persegi-pink-gradient.jpg', 'Warna: frame hitam glossy, lensa pink gradasi | Ukuran frame: 56-18-145 mm | Lebar lensa: 56 mm | Tinggi lensa: 50 mm | Berat: 27 gram | Dimensi: 14,5 x 5,4 x 4,5 cm | Bahan: frame asetat | Lensa: lensa pink gradasi UV400, blue light reduction 25%, anti-fog | Negara asal: China', 16, 4.8, 188, 0, '2026-12-20 11:00:00', 'admin'),
('Uniqlo Persegi Rectangle Black', 'SUNGLASSES', 499000, 'uniqlo-persegi-rectangle-black.jpg', 'Warna: frame hitam tebal, lensa abu gelap | Ukuran frame: 55-18-145 mm | Lebar lensa: 55 mm | Tinggi lensa: 40 mm | Berat: 29 gram | Dimensi: 14,5 x 4,6 x 4,5 cm | Bahan: frame asetat tebal | Lensa: lensa gelap UV400, blue light reduction 25%, anti-fog | Negara asal: China', 15, 4.7, 142, 0, '2026-12-20 12:00:00', 'admin'),
('Uniqlo Boston Kombinasi Clear', 'SUNGLASSES', 499000, 'uniqlo-boston-kombinasi-clear.jpg', 'Warna: frame krem transparan, lensa biru muda | Ukuran frame: 54-19-145 mm | Lebar lensa: 54 mm | Tinggi lensa: 46 mm | Berat: 25 gram | Dimensi: 14,5 x 5,0 x 4,5 cm | Bahan: frame asetat kombinasi | Lensa: lensa biru muda UV400, blue light reduction 25%, anti-fog | Negara asal: China', 17, 4.8, 176, 0, '2026-12-20 13:00:00', 'admin'),
('Uniqlo Persegi Tebal Sport', 'SUNGLASSES', 499000, 'uniqlo-persegi-tebal-sport.jpg', 'Warna: frame hitam doff model sport, lensa abu mirror | Ukuran frame: 58-16-140 mm | Lebar lensa: 58 mm | Tinggi lensa: 44 mm | Berat: 24 gram | Dimensi: 14,2 x 4,8 x 4,4 cm | Bahan: frame plastik ringan fleksibel, half-rim | Lensa: lensa mirror UV400, blue light reduction 25%, anti-fog | Negara asal: China', 19, 4.7, 131, 0, '2026-12-20 14:00:00', 'admin'),
('Uniqlo Wellington Nerd Black', 'MAN', 499000, 'uniqlo-wellington-nerd-black.jpg', 'Warna: frame hitam glossy, lensa bening | Ukuran frame: 50-21-145 mm | Lebar lensa: 50 mm | Tinggi lensa: 44 mm | Berat: 26 gram | Dimensi: 14,5 x 4,8 x 4,5 cm | Bahan: frame asetat tebal aksen rivet metal | Lensa: lensa bening UV400, blue light reduction 25%, anti-fog, bisa dipasang lensa minus/plus/silinder | Negara asal: China', 21, 4.9, 238, 0, '2026-12-20 15:00:00', 'admin');

CREATE TABLE orders (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(30) NOT NULL,
    metode VARCHAR(30) NOT NULL,
    kartu_last4 VARCHAR(4) NOT NULL DEFAULT '',
    total DECIMAL(12,2) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Baru',
    tanggal DATETIME NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE order_items (
    id INT NOT NULL AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    qty INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    PRIMARY KEY (id)
);
