CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;

CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  email VARCHAR(100),
  judul_buku VARCHAR(150),
  tgl_pinjam DATE,
  tgl_kembali DATE,
  denda INT
);
