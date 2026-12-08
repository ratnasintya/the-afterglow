CREATE DATABASE IF NOT EXISTS wisata_ciamis CHARACTER SET utf8mb4;
USE wisata_ciamis;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);
-- login: admin / password
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

CREATE TABLE IF NOT EXISTS wisata (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  kategori ENUM('Danau','Gunung','Air Terjun','Hutan','Lainnya') NOT NULL DEFAULT 'Lainnya',
  kecamatan VARCHAR(80) NOT NULL,
  deskripsi TEXT NOT NULL,
  tiket VARCHAR(60) DEFAULT 'Cek di lokasi',
  jam_buka VARCHAR(60) DEFAULT '-',
  maps_url VARCHAR(500) DEFAULT '',
  gambar VARCHAR(500) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- DATA CONTOH: mohon diverifikasi & dilengkapi lewat halaman admin
INSERT INTO wisata (nama,kategori,kecamatan,deskripsi,tiket,jam_buka) VALUES
('Situ Lengkong Panjalu','Danau','Panjalu','Danau luas dengan pulau kecil di tengahnya (Nusa Gede) yang dikelilingi hutan. Bisa naik perahu untuk berkeliling dan berziarah.','Cek di lokasi','Setiap hari'),
('Gunung Sawal','Gunung','Panjalu','Kawasan pegunungan dan cagar alam dengan hutan tropis, jalur pendakian, dan udara sejuk.','Cek di lokasi','Setiap hari'),
('Contoh Curug Ciamis','Air Terjun','Ciamis','Ganti dengan data curug asli yang kalian survei di Kab. Ciamis.','Cek di lokasi','-');