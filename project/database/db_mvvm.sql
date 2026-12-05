-- Membuat database aplikasi jika belum ada
CREATE DATABASE IF NOT EXISTS db_mvvm;
-- Menggunakan database db_mvvm
USE db_mvvm;

-- Hapus tabel lama (urutan anak dulu agar tidak bentrok foreign key)
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS pelanggan;
DROP TABLE IF EXISTS kategori;

-- Tabel 1: kategori (induk dari menu)
CREATE TABLE kategori (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,   -- primary key kategori
    nama_kategori VARCHAR(100) NOT NULL,              -- nama kategori
    deskripsi VARCHAR(150) NOT NULL                   -- keterangan singkat kategori
);

-- Tabel 2: menu (relasi ke kategori)
CREATE TABLE menu (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,   -- primary key menu
    id_kategori INT(11) NOT NULL,                     -- foreign key ke kategori.id
    nama_menu VARCHAR(100) NOT NULL,                  -- nama menu
    harga INT(11) NOT NULL,                           -- harga menu (rupiah)
    FOREIGN KEY (id_kategori) REFERENCES kategori(id)
        ON DELETE CASCADE ON UPDATE CASCADE           -- hapus kategori => menu ikut terhapus
);

-- Tabel 3: pelanggan
CREATE TABLE pelanggan (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,   -- primary key pelanggan
    nama_pelanggan VARCHAR(100) NOT NULL,             -- nama pelanggan
    kontak VARCHAR(50) NOT NULL                       -- nomor kontak pelanggan
);

-- Tabel 4: pesanan (relasi ke pelanggan dan menu)
CREATE TABLE pesanan (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,   -- primary key pesanan
    id_pelanggan INT(11) NOT NULL,                    -- foreign key ke pelanggan.id
    id_menu INT(11) NOT NULL,                         -- foreign key ke menu.id
    jumlah INT(11) NOT NULL,                          -- jumlah porsi yang dipesan
    status VARCHAR(20) NOT NULL DEFAULT 'Diproses',   -- status pesanan
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id)
        ON DELETE CASCADE ON UPDATE CASCADE,          -- hapus pelanggan => pesanan ikut terhapus
    FOREIGN KEY (id_menu) REFERENCES menu(id)
        ON DELETE CASCADE ON UPDATE CASCADE           -- hapus menu => pesanan ikut terhapus
);

-- Data awal kategori
INSERT INTO kategori (nama_kategori, deskripsi) VALUES
('Kopi', 'Minuman berbahan dasar biji kopi pilihan'),
('Non-Kopi', 'Minuman segar tanpa kopi'),
('Camilan', 'Makanan ringan teman ngopi');

-- Data awal menu
INSERT INTO menu (id_kategori, nama_menu, harga) VALUES
(1, 'Espresso', 18000),
(1, 'Kopi Susu Maja', 22000),
(1, 'Caramel Latte', 28000),
(2, 'Matcha Latte', 27000),
(2, 'Coklat Panas', 24000),
(3, 'Kentang Goreng', 20000),
(3, 'Roti Bakar', 18000);

-- Data awal pelanggan
INSERT INTO pelanggan (nama_pelanggan, kontak) VALUES
('Rina Putri', '081234567801'),
('Dimas Pratama', '081234567802'),
('Sari Lestari', '081234567803');

-- Data awal pesanan
INSERT INTO pesanan (id_pelanggan, id_menu, jumlah, status) VALUES
(1, 2, 2, 'Selesai'),
(2, 3, 1, 'Diproses'),
(3, 6, 1, 'Diproses'),
(1, 7, 2, 'Diproses');
