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
('Essential Hoodie', 'MAN', 299000, 'hoodie.jpg', 'Premium quality hoodie perfect for everyday wear.', 40, 4.8, 320, 0, '2026-12-19 08:00:00', 'admin'),
('Air Max 270', 'MAN', 1299000, 'sneakers.jpg', 'Iconic comfort meets modern style.', 25, 4.9, 512, 1, '2026-12-19 08:05:00', 'admin'),
('Wireless Headphone', 'MAN', 399000, 'headphone.jpg', 'Industry-leading noise cancellation.', 60, 4.7, 430, 1, '2026-12-19 08:10:00', 'admin'),
('Smart Watch Series 9', 'MAN', 1999000, 'smartwatch.jpg', 'Track your health and stay connected.', 18, 4.8, 210, 0, '2026-12-19 08:15:00', 'admin'),
('Stainless Steel Bottle', 'WOMAN', 149000, 'bottle.jpg', 'Keeps your drink cold all day long.', 80, 4.6, 150, 0, '2026-12-19 08:20:00', 'admin'),
('Aviator Sunglasses', 'SUNGLASSES', 899000, 'sunglasses.jpg', 'Classic aviator style with UV protection.', 35, 4.7, 180, 0, '2026-12-19 08:25:00', 'admin'),
('Glow Serum', 'WOMAN', 349000, 'serum.jpg', 'Lightweight serum for a healthy glow.', 50, 4.9, 260, 0, '2026-12-18 08:00:00', 'admin'),
('Flex Sport Bra', 'WOMAN', 299000, 'sportbra.jpg', 'Breathable support for daily training.', 45, 4.6, 140, 0, '2026-12-18 08:05:00', 'admin'),
('Ceramic Vase Decor', 'WOMAN', 429000, 'vase.jpg', 'Minimal ceramic vase for a warm corner.', 20, 4.8, 90, 0, '2026-12-18 08:10:00', 'admin'),
('Classic Steel Watch', 'MAN', 1499000, 'watch.jpg', 'Timeless steel watch for every outfit.', 15, 4.9, 300, 0, '2026-12-18 08:15:00', 'admin'),
('KacamataKita Earbuds', 'MAN', 799000, 'earbuds.jpg', 'Clear sound, compact charging case.', 70, 4.7, 390, 1, '2026-12-18 08:20:00', 'admin'),
('Flash Runner Orange', 'MAN', 1199000, 'orange-shoes.jpg', 'Lightweight runner built for speed.', 22, 4.8, 275, 0, '2026-12-18 08:25:00', 'admin');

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
