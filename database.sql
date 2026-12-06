CREATE DATABASE IF NOT EXISTS basecamp_rental CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE basecamp_rental;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','kasir','user') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE alat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori VARCHAR(40) NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  harga_per_hari INT NOT NULL DEFAULT 0,
  kondisi ENUM('baik','perlu perbaikan') NOT NULL DEFAULT 'baik',
  foto VARCHAR(150) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE sewa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  penyewa VARCHAR(80) NOT NULL,
  alat_id INT NOT NULL,
  jumlah INT NOT NULL,
  tgl_mulai DATE NOT NULL,
  durasi INT NOT NULL,
  total INT NOT NULL,
  status ENUM('menunggu','dipinjam','selesai','dibatalkan') NOT NULL DEFAULT 'menunggu',
  tgl_selesai DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (alat_id) REFERENCES alat(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO users (nama,email,password,role) VALUES
('Admin Basecamp','admin@basecamp.test','$2b$10$gMtRUl/NV90TKJ3XCUUSsuCXTbWyk6H6y4UFVmLVbmv2Wz9QGe4bm','admin'),
('Kasir Basecamp','kasir@basecamp.test','$2b$10$qRFKzYWsjjbxcWSHhoEZxeZmE5cRkIzejHiCHmUmP7i/LaMs6WrX.','kasir');

INSERT INTO alat (nama,kategori,stok,harga_per_hari,kondisi,foto) VALUES
('Tenda Dome 4 Orang','Tenda',6,45000,'baik','img/seed/tenda.svg'),
('Carrier 60L','Tas',10,25000,'baik','img/seed/carrier.svg'),
('Kompor Portable','Masak',8,10000,'baik','img/seed/kompor.svg'),
('Sleeping Bag Polar','Tidur',12,15000,'baik','img/seed/sleepingbag.svg'),
('Matras Gulung','Tidur',15,5000,'baik','img/seed/matras.svg'),
('Headlamp 300 Lumen','Penerangan',9,8000,'baik','img/seed/headlamp.svg');

ALTER TABLE alat ADD COLUMN foto VARCHAR(150) NULL AFTER kondisi;