CREATE DATABASE IF NOT EXISTS pos_fotokopi;
USE pos_fotokopi;

-- Tabel Users
CREATE TABLE users_isal_2230511093 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL
);

-- Insert user default. Username: admin, Password: admin123
INSERT INTO users_isal_2230511093 (username, password, nama_lengkap) 
VALUES ('admin', '$2a$12$ZsIlCq91QoQddlgH1p/XRuhGNADaXOI9UzjvC/2AtF/YZ3U9KP/lm', 'Administrator');

-- Tabel Produk
CREATE TABLE produk_isal_2230511093 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_produk VARCHAR(20) NOT NULL UNIQUE,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    jenis VARCHAR(50)
);

-- Tabel Gambar Produk
CREATE TABLE gambar_produk_isal_2230511093 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    FOREIGN KEY (produk_id) REFERENCES produk_isal_2230511093(id) ON DELETE CASCADE
);

-- Tabel Transaksi
CREATE TABLE transaksi_isal_2230511093 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_invoice VARCHAR(50) NOT NULL UNIQUE,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL,
    bayar DECIMAL(12,2) NOT NULL,
    kembali DECIMAL(12,2) NOT NULL,
    signature LONGTEXT,
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users_isal_2230511093(id)
);

-- Tabel Detail Transaksi (Sudah dilengkapi ON DELETE CASCADE agar produk bisa dihapus)
CREATE TABLE detail_transaksi_isal_2230511093 (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    produk_id INT NOT NULL,
    qty INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi_isal_2230511093(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk_isal_2230511093(id) ON DELETE CASCADE
);