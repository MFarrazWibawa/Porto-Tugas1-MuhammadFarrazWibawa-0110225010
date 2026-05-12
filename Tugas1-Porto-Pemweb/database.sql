-- Personal Homepage Database Setup
-- Run this SQL script to create the database and tables

CREATE DATABASE IF NOT EXISTS personal_homepage CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE personal_homepage;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Level table
CREATE TABLE IF NOT EXISTS level (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

-- Studies table
CREATE TABLE IF NOT EXISTS studies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    idlevel INT NOT NULL,
    keterangan TEXT,
    tahun_lulus YEAR,
    foto_sekolah VARCHAR(255),
    FOREIGN KEY (idlevel) REFERENCES level(id) ON DELETE CASCADE
);

-- Default admin user (password: password)
-- Hash dibuat dengan: password_hash('password', PASSWORD_DEFAULT)
-- Jalankan fix_password.php jika hash ini tidak bekerja di server Anda
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$TKh8H1.PfbuNi73AdLnLjuoKSgfbx5ESVAmNM8y2sbFiTFcO.Nds6', 'Administrator')
ON DUPLICATE KEY UPDATE username=username;

-- Sample level data
INSERT INTO level (nama) VALUES 
('TK'), ('SD'), ('SMP'), ('SMA'), ('D3'), ('S1'), ('S2'), ('S3')
ON DUPLICATE KEY UPDATE nama=nama;
