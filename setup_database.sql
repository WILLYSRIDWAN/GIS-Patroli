-- ============================================
-- SCRIPT LENGKAP DATABASE SIG PATROLI
-- Nama Database: sig_patroli
-- Sistem Informasi Geografis Monitoring Lokasi dan Pelaporan Petugas Patroli
-- PT Servanda Service Kebayoran Lama
-- ============================================

-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS sig_patroli;
USE sig_patroli;

-- 2. Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'petugas', 'supervisor') NOT NULL,
    ttl VARCHAR(100),
    nim VARCHAR(50),
    area VARCHAR(100),
    foto VARCHAR(255) COMMENT 'URL foto petugas',
    pangkat VARCHAR(50) COMMENT 'Pangkat security guard',
    status_online ENUM('online', 'offline') DEFAULT 'offline',
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Area Patroli
CREATE TABLE IF NOT EXISTS area_patroli (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    radius INT NOT NULL COMMENT 'Radius dalam meter',
    warna VARCHAR(7) DEFAULT '#1e3c72',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 4. Tabel Checkpoint
CREATE TABLE IF NOT EXISTS checkpoint (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_area INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    urutan INT NOT NULL COMMENT 'Urutan checkpoint dalam rute',
    wajib_foto BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_area) REFERENCES area_patroli(id) ON DELETE CASCADE
);

-- 5. Tabel Lokasi Patroli
CREATE TABLE IF NOT EXISTS lokasi_patroli (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    aktivitas VARCHAR(255),
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE
);

-- 6. Tabel Laporan Patroli
CREATE TABLE IF NOT EXISTS laporan_patroli (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    status_area ENUM('aman', 'tidak aman') DEFAULT 'aman',
    jenis_laporan ENUM('rutin', 'insiden', 'darurat') DEFAULT 'rutin',
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE
);

-- 7. Tabel Foto Patroli
CREATE TABLE IF NOT EXISTS foto_patroli (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_laporan INT,
    id_checkpoint INT,
    id_petugas INT NOT NULL,
    url_foto VARCHAR(255) NOT NULL,
    deskripsi VARCHAR(255),
    tipe_foto ENUM('bukti_patroli', 'bukti_kejadian', 'dokumentasi') DEFAULT 'bukti_patroli',
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_laporan) REFERENCES laporan_patroli(id) ON DELETE CASCADE,
    FOREIGN KEY (id_checkpoint) REFERENCES checkpoint(id) ON DELETE CASCADE,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE
);

-- 8. Tabel Log Aktivitas
CREATE TABLE IF NOT EXISTS log_aktivitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    id_checkpoint INT,
    jenis_aktivitas ENUM('check_in', 'check_out', 'mulai_patroli', 'selesai_patroli', 'kirim_laporan') NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    catatan TEXT,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_checkpoint) REFERENCES checkpoint(id) ON DELETE SET NULL
);

-- 9. Tabel Notifikasi
CREATE TABLE IF NOT EXISTS notifikasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    tipe ENUM('info', 'warning', 'error', 'success') DEFAULT 'info',
    dibaca BOOLEAN DEFAULT FALSE,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE
);

-- 10. Tabel Riwayat Patroli
CREATE TABLE IF NOT EXISTS riwayat_patroli (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    tanggal_patroli DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME,
    total_checkpoint INT DEFAULT 0,
    checkpoint_dikunjungi INT DEFAULT 0,
    total_laporan INT DEFAULT 0,
    status_patroli ENUM('berjalan', 'selesai', 'terlambat') DEFAULT 'berjalan',
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE
);

-- 11. Tabel Zona Keamanan (legacy, tetap dipertahankan)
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

-- 12. Tabel Log Keamanan (legacy, tetap dipertahankan)
CREATE TABLE IF NOT EXISTS log_keamanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_petugas INT NOT NULL,
    id_zona INT NOT NULL,
    aksi ENUM('masuk', 'keluar') NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    longitude DECIMAL(11, 8) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (id_zona) REFERENCES zona_keamanan(id) ON DELETE CASCADE
);

-- 13. Tabel Laporan (legacy, untuk backward compatibility)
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
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- INSERT DATA DEFAULT
-- ============================================

-- Insert User Admin Default
INSERT INTO users (nama, username, password, role, ttl, nim, area, foto, pangkat) VALUES
('Administrator', 'admin', 'admin', 'admin', 'Jakarta, 01-01-2000', '12345', 'Kantor Pusat', '', 'Administrator');

-- Insert User Petugas Contoh
INSERT INTO users (nama, username, password, role, ttl, nim, area, foto, pangkat) VALUES
('Budi Santoso', 'petugas', '123', 'petugas', 'Jakarta, 01-01-2001', '67890', 'Bumi Pakubuwono', '', 'Security Guard'),
('Ahmad Supriadi', 'supervisor', '123', 'supervisor', 'Jakarta, 15-05-1990', '54321', 'Kantor Pusat', '', 'Chief Security');

-- Insert Area Patroli Default
INSERT INTO area_patroli (nama, deskripsi, latitude, longitude, radius, warna) VALUES
('Area Kantor Pusat', 'Area kantor utama PT Servanda Service', -6.239000, 106.775000, 500, '#1e3c72'),
('Area Parkir', 'Area parkir kendaraan', -6.240000, 106.776000, 200, '#4CAF50'),
('Area Gudang', 'Area penyimpanan barang', -6.238000, 106.774000, 300, '#FF9800'),
('Gerbang Utama', 'Gerbang masuk utama', -6.241000, 106.777000, 150, '#F44336');

-- Insert Checkpoint Default
INSERT INTO checkpoint (id_area, nama, deskripsi, latitude, longitude, urutan, wajib_foto) VALUES
(1, 'Lobby Kantor', 'Lobby utama kantor', -6.239000, 106.775000, 1, TRUE),
(1, 'Ruang Server', 'Ruang server IT', -6.239100, 106.775100, 2, TRUE),
(2, 'Parkir A', 'Area parkir A', -6.240000, 106.776000, 3, TRUE),
(2, 'Parkir B', 'Area parkir B', -6.240100, 106.776100, 4, TRUE),
(3, 'Gudang Utama', 'Gudang penyimpanan utama', -6.238000, 106.774000, 5, TRUE),
(4, 'Gerbang Masuk', 'Gerbang masuk utama', -6.241000, 106.777000, 6, TRUE);

-- Insert Data Zona Keamanan Default
INSERT INTO zona_keamanan (nama, status, latitude, longitude, radius, warna, deskripsi) VALUES
('Zona Aman - Area Pusat', 'aman', -6.200000, 106.816666, 1000, '#4CAF50', 'Area dengan tingkat keamanan tinggi'),
('Zona Waspada - Area Timur', 'waspada', -6.210000, 106.830000, 800, '#FFC107', 'Area yang perlu pengawasan'),
('Zona Bahaya - Area Utara', 'bahaya', -6.180000, 106.800000, 600, '#F44336', 'Area dengan risiko tinggi');

-- ============================================
-- SELESAI
-- Database sig_patroli telah dibuat dengan lengkap
-- Total 13 tabel untuk sistem monitoring patroli komprehensif
-- ============================================
