-- =====================================================
-- FILE: buku_tamu.sql
-- Fungsi: Membuat database dan tabel buku_tamu
-- Cara pakai: Import ke phpMyAdmin
-- =====================================================

-- Langkah 1: Buat Database baru bernama db_bukutamu
CREATE DATABASE IF NOT EXISTS db_bukutamu 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Langkah 2: Pilih database yang akan digunakan
USE db_bukutamu;

-- Langkah 3: Buat tabel buku_tamu
CREATE TABLE IF NOT EXISTS buku_tamu (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    instansi VARCHAR(100) NOT NULL,
    tujuan TEXT NOT NULL,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Langkah 4: (Opsional) Data contoh untuk testing
INSERT INTO buku_tamu (nama, instansi, tujuan, tanggal, waktu) VALUES
('Ahmad Fauzi', 'SMA Negeri 1 Jakarta', 'Bertemu dengan Kepala Sekolah untuk koordinasi program OSIS', '2026-06-07', '09:30:00'),
('Siti Rahayu', 'Dinas Pendidikan Kota', 'Inspeksi dan evaluasi sarana prasarana sekolah', '2026-06-07', '10:15:00'),
('Budi Santoso', 'PT. Maju Jaya', 'Penyerahan beasiswa untuk siswa berprestasi', '2026-06-07', '08:45:00');