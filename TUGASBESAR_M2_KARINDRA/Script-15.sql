CREATE DATABASE IF NOT EXISTS modul_data_pelanggan
USE modul_data_pelanggan;

CREATE TABLE IF NOT EXISTS pengguna (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  nama          VARCHAR(100) NOT NULL,
  email         VARCHAR(100) NOT NULL UNIQUE,
  telepon       VARCHAR(20)  NOT NULL UNIQUE,
  password      VARCHAR(255) NOT NULL,           
  peran         ENUM('owner','kasir','pelanggan') NOT NULL DEFAULT 'pelanggan',
  status_aktif  TINYINT(1) NOT NULL DEFAULT 1,
  dibuat_pada   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pelanggan (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  nama             VARCHAR(100) NOT NULL,
  telepon          VARCHAR(20)  NOT NULL UNIQUE,
  email            VARCHAR(100) NULL,
  alamat           TEXT NULL,
  catatan_khusus   TEXT NULL,   
  dibuat_pada      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  diubah_pada      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO pelanggan (nama, telepon, email, alamat, catatan_khusus) VALUES
('Siti Aminah',   '081234567890', 'siti@mail.com',  'Jl. Melati No. 5, Jakarta',   'Kebaya sutra: cuci tangan, jangan diperas'),
('Budi Santoso',  '081298765432', 'budi@mail.com',  'Jl. Kenanga No. 12, Depok',   'Jas wol: setrika suhu rendah'),
('Rina Wulandari','085711223344', NULL,             'Perum Griya Asri B3, Bekasi', NULL);
