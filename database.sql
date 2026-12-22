-- Skema Database Sistem Pendataan Mahasiswa
-- Import file ini melalui phpMyAdmin atau MySQL CLI

CREATE DATABASE IF NOT EXISTS mahasiswa_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE mahasiswa_db;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(120) NOT NULL,
    prodi VARCHAR(80) NOT NULL,
    angkatan YEAR NOT NULL,
    email VARCHAR(120) NOT NULL,
    status ENUM('Aktif', 'Cuti', 'Lulus') NOT NULL DEFAULT 'Aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Contoh data awal untuk pengujian dan dokumentasi screenshot
INSERT INTO mahasiswa (nim, nama, prodi, angkatan, email, status) VALUES
('202401001', 'Raka Pratama', 'Teknik Informatika', 2024, 'raka.pratama@example.ac.id', 'Aktif'),
('202401002', 'Siti Nurhaliza', 'Sistem Informasi', 2024, 'siti.nurhaliza@example.ac.id', 'Aktif'),
('202302014', 'Budi Santoso', 'Teknik Informatika', 2023, 'budi.santoso@example.ac.id', 'Aktif'),
('202302028', 'Nadia Putri', 'Sistem Informasi', 2023, 'nadia.putri@example.ac.id', 'Cuti'),
('202203005', 'Dimas Wijaya', 'Manajemen Informatika', 2022, 'dimas.wijaya@example.ac.id', 'Lulus'),
('202401019', 'Aulia Rahman', 'Teknik Informatika', 2024, 'aulia.rahman@example.ac.id', 'Aktif');
