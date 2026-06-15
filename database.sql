-- Database: sig patroli
-- SQL Script untuk membuat tabel zona keamanan

-- Tabel users (jika belum ada)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas') NOT NULL,
    ttl VARCHAR(100),
    nim VARCHAR(50),
    area VARCHAR(100)
);

-- Tabel lokasi_patroli (jika belum ada)
CREATE TABLE IF NOT EXISTS lokasi_patroli (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    aktivitas VARCHAR(255),
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id)
);

-- Tabel laporan (jika belum ada)
CREATE TABLE IF NOT EXISTS laporan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    nama VARCHAR(100),
    ttl VARCHAR(100),
    nim VARCHAR(50),
    area VARCHAR(100),
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    jenis VARCHAR(50) DEFAULT 'Laporan',
    aktivitas TEXT,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id)
);

-- Tabel zona_keamanan
CREATE TABLE IF NOT EXISTS zona_keamanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    status ENUM('aman', 'waspada', 'bahaya') NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    radius INT NOT NULL COMMENT 'Radius dalam meter',
    warna VARCHAR(7) NOT NULL COMMENT 'Warna hex',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data zona keamanan default
INSERT INTO zona_keamanan (nama, status, latitude, longitude, radius, warna, deskripsi) VALUES
('Zona Aman - Area Pusat', 'aman', -6.200000, 106.816666, 1000, '#4CAF50', 'Area dengan tingkat keamanan tinggi'),
('Zona Waspada - Area Timur', 'waspada', -6.210000, 106.830000, 800, '#FFC107', 'Area yang perlu pengawasan'),
('Zona Bahaya - Area Utara', 'bahaya', -6.180000, 106.800000, 600, '#F44336', 'Area dengan risiko tinggi');

-- Tabel log_keamanan (untuk mencatat saat petugas masuk/keluar zona)
CREATE TABLE IF NOT EXISTS log_keamanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    id_zona INT NOT NULL,
    aksi ENUM('masuk', 'keluar') NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id),
    FOREIGN KEY (id_zona) REFERENCES zona_keamanan(id)
);

-- Update users table untuk menambah kolom area (jika belum ada)
ALTER TABLE users ADD COLUMN IF NOT EXISTS area VARCHAR(100);
