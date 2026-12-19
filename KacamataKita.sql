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
('Wooden Round Frame', 'MAN', 399000, 'frame-kayu.jpg', 'Frame bulat motif kayu, ringan dan nyaman untuk pemakaian harian.', 40, 4.8, 430, 1, '2026-12-19 08:00:00', 'admin'),
('Aviator Steel Frame', 'MAN', 449000, 'aviator-steel.jpg', 'Frame aviator metal tipis dengan tampilan klasik dan elegan.', 25, 4.9, 340, 0, '2026-12-19 08:05:00', 'admin'),
('Black Metal Frame', 'MAN', 379000, 'black-metal.jpg', 'Frame metal hitam minimalis, cocok untuk kerja dan acara formal.', 35, 4.7, 260, 0, '2026-12-19 08:10:00', 'admin'),
('Trio Frame Collection', 'MAN', 549000, 'trio-frame.jpg', 'Koleksi tiga frame pilihan untuk berganti gaya setiap hari.', 18, 4.8, 180, 0, '2026-12-19 08:15:00', 'admin'),
('Pink Square Frame', 'WOMAN', 329000, 'pink-square.jpg', 'Frame kotak pink lembut dengan lensa berwarna, manis dan playful.', 50, 4.9, 390, 1, '2026-12-19 08:20:00', 'admin'),
('Rose Gold Round Frame', 'WOMAN', 359000, 'rose-gold-round.jpg', 'Frame bulat rose gold dengan lensa pink, feminin dan ringan.', 45, 4.8, 310, 0, '2026-12-19 08:25:00', 'admin'),
('Gold Square Frame', 'WOMAN', 389000, 'gold-square.jpg', 'Frame kotak gold tipis, bersih dan elegan untuk semua outfit.', 30, 4.7, 220, 0, '2026-12-18 08:00:00', 'admin'),
('Clear Tortoise Frame', 'WOMAN', 419000, 'clear-tortoise.jpg', 'Frame transparan motif tortoise, premium dan tidak pasaran.', 20, 4.9, 200, 0, '2026-12-18 08:05:00', 'admin'),
('Aviator Sunglasses', 'SUNGLASSES', 499000, 'sunglasses.jpg', 'Sunglasses aviator klasik dengan perlindungan UV untuk siang hari.', 35, 4.9, 512, 1, '2026-12-18 08:10:00', 'admin'),
('Colorful Sunglasses', 'SUNGLASSES', 459000, 'colorful-sunglasses.jpg', 'Sunglasses warna-warni untuk gaya santai dan liburan.', 60, 4.8, 360, 1, '2026-12-18 08:15:00', 'admin'),
('Beige Frame Collection', 'SUNGLASSES', 529000, 'frame-beige.jpg', 'Koleksi frame beige dan hitam, netral untuk semua warna kulit.', 22, 4.7, 170, 0, '2026-12-18 08:20:00', 'admin'),
('Mint Minimal Frame', 'SUNGLASSES', 319000, 'mint-frame.jpg', 'Frame minimalis segar untuk tampilan bersih sehari-hari.', 55, 4.6, 150, 0, '2026-12-18 08:25:00', 'admin');
