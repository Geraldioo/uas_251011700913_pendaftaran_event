-- Database untuk UAS Pemrograman Web II
-- Nama : Geraldioo
-- NIM  : 251011700913
-- Kategori : Data Pendaftaran Event

CREATE DATABASE IF NOT EXISTS uas_251011700913_pendaftaran_event;
USE uas_251011700913_pendaftaran_event;

-- Tabel untuk login & registrasi user
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel data pendaftaran event
-- id baris pertama sengaja diisi NIM sesuai ketentuan soal
CREATE TABLE pendaftaran_event (
    id BIGINT PRIMARY KEY,
    nama_peserta VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_telepon VARCHAR(20) NOT NULL,
    nama_event VARCHAR(100) NOT NULL,
    tanggal_event DATE NOT NULL,
    status ENUM('Menunggu','Diterima','Ditolak') DEFAULT 'Menunggu',
    bukti_pembayaran VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Data awal, baris pertama id = NIM mahasiswa (251011700913)
INSERT INTO pendaftaran_event
(id, nama_peserta, email, no_telepon, nama_event, tanggal_event, status, bukti_pembayaran)
VALUES
(251011700913, 'Geraldioo', 'geraldioo@gmail.com', '081234567890', 'Seminar Teknologi Informasi', '2026-07-10', 'Diterima', NULL),
(251011700914, 'Bryan Geraldio', 'bryan@gmail.com', '081234567891', 'Workshop Web Development', '2026-07-15', 'Menunggu', NULL),
(251011700915, 'Angga Yulianto', 'angga@gmail.com', '081234567892', 'Seminar Teknologi Informasi', '2026-07-10', 'Diterima', NULL),
(251011700916, 'Eka Prasetyo', 'eka@gmail.com', '081234567893', 'Pelatihan UI/UX Design', '2026-07-20', 'Ditolak', NULL),
(251011700917, 'Samso Supriyatna', 'samso@gmail.com', '081234567894', 'Workshop Web Development', '2026-07-15', 'Menunggu', NULL);
