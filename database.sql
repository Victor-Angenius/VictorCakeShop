CREATE DATABASE IF NOT EXISTS toko_kue;
USE toko_kue;

CREATE TABLE IF NOT EXISTS kue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    icon VARCHAR(255)
);

ALTER TABLE kue ADD COLUMN kategori_id INT DEFAULT NULL;
ALTER TABLE kue ADD FOREIGN KEY (kategori_id) REFERENCES kategori(id);

INSERT INTO kategori (nama, icon) VALUES
('Red Velvet', 'https://img.icons8.com/emoji/48/000000/shortcake.png'),
('Chocolate', 'https://img.icons8.com/emoji/48/000000/chocolate-bar.png'),
('Cheese Cake', 'https://img.icons8.com/emoji/48/000000/cake.png'),
('Christmas Special', 'https://img.icons8.com/emoji/48/000000/christmas-tree-emoji.png');

CREATE TABLE IF NOT EXISTS promo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL,
    deskripsi VARCHAR(255),
    diskon_persen INT NOT NULL,
    tanggal_mulai DATE,
    tanggal_selesai DATE
);

INSERT INTO promo (kode, deskripsi, diskon_persen, tanggal_mulai, tanggal_selesai) VALUES
('REDXMAS', 'Diskon Natal 20% untuk semua Red Velvet!', 20, '2025-12-01', '2025-12-31'),
('CHEESE10', 'Diskon 10% untuk semua Cheese Cake', 10, '2025-11-01', '2025-12-31');

CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL,
    status ENUM('pending','proses','selesai','batal') DEFAULT 'pending'
);

CREATE TABLE IF NOT EXISTS pesanan_detail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    kue_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id),
    FOREIGN KEY (kue_id) REFERENCES kue(id)
);

CREATE TABLE IF NOT EXISTS testimoni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    avatar VARCHAR(255)
);

INSERT INTO testimoni (nama, isi, avatar) VALUES
('Maria', 'Kuenya lembut banget, cocok buat Natal bareng keluarga. Anak-anak suka Red Velvet-nya!', 'https://img.icons8.com/emoji/48/000000/santa-claus-emoji.png'),
('Budi', 'Pelayanan ramah, pengiriman cepat, dan kue Natalnya super enak. Pasti order lagi!', 'https://img.icons8.com/emoji/48/000000/snowman-emoji.png'),
('Sinta', 'Desain kuenya lucu, rasanya pas, dan cocok banget buat hampers Natal. Recommended!', 'https://img.icons8.com/emoji/48/000000/woman-elf.png');

CREATE TABLE IF NOT EXISTS galeri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    tanggal_upload DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO galeri (judul, gambar, deskripsi) VALUES
('Red Velvet Christmas Cake', 'Red Velvet swiss roll.png', 'Kue Red Velvet spesial Natal dengan dekorasi pohon cemara.'),
('Lamington', 'lamington.jpg', 'Kue coklat lembut dengan taburan gula salju, cocok untuk musim dingin.');

CREATE TABLE IF NOT EXISTS kontak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    pesan TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE galeri ADD COLUMN kategori_id INT DEFAULT NULL;
ALTER TABLE galeri ADD FOREIGN KEY (kategori_id) REFERENCES kategori(id);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS komentar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    isi TEXT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP
);
