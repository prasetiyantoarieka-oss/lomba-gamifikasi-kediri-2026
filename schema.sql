-- Database: lomba_gamifikasi_kediri
CREATE DATABASE IF NOT EXISTS lomba_gamifikasi_kediri
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lomba_gamifikasi_kediri;

-- ---------------------------------------------------------------------------
-- Tabel User (Admin & Juri)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  name VARCHAR(150) NOT NULL,
  role ENUM('admin','juri') NOT NULL DEFAULT 'juri',
  expertise VARCHAR(150) NULL COMMENT 'Bidang keahlian juri',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password default: 'admin123' untuk admin, 'juri123' untuk juri
INSERT INTO users (username, password_hash, name, role, expertise) VALUES
  ('admin', '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Dinas Pendidikan', 'admin', 'Administrator'),
  ('juri1', '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ari Eka Prasetiyanto', 'juri', 'Pendidikan'),
  ('juri2', '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Mahfudz', 'juri', 'Praktisi'),
  ('juri3', '$2a$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Andry Cahyo Prihandono', 'juri', 'Praktisi')
ON DUPLICATE KEY UPDATE name = VALUES(name), expertise = VALUES(expertise);

-- ---------------------------------------------------------------------------
-- Tabel Pendaftar (Peserta / Guru SD)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pendaftar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_registrasi VARCHAR(20) NOT NULL UNIQUE COMMENT 'contoh: KDR-2026-00001',
  nama VARCHAR(150) NOT NULL,
  nip VARCHAR(50) NOT NULL COMMENT 'NIP / NUPTK / PegID',
  status_kepegawaian ENUM('PNS','PPPK','Non-ASN') NOT NULL DEFAULT 'Non-ASN',
  sekolah VARCHAR(200) NOT NULL,
  kecamatan VARCHAR(100) NOT NULL,
  wa VARCHAR(30) NOT NULL,
  judul VARCHAR(250) NOT NULL,
  fase ENUM('Fase A (Kelas 1-2)','Fase B (Kelas 3-4)','Fase C (Kelas 5-6)') NOT NULL,
  mapel VARCHAR(150) NOT NULL,
  deskripsi TEXT NULL,
  file_gim VARCHAR(500) NULL,
  file_rpp VARCHAR(500) NULL,
  file_petunjuk VARCHAR(500) NULL,
  file_sk_aktif VARCHAR(500) NULL,
  file_pernyataan VARCHAR(500) NULL,
  file_implementasi VARCHAR(500) NULL,
  link_teaser VARCHAR(500) NULL,
  link_drive VARCHAR(500) NULL COMMENT 'Link Google Drive publik berisi seluruh bukti & dokumen berkas',
  status_verifikasi ENUM('Belum Diverifikasi','Terverifikasi','Perlu Perbaikan') NOT NULL DEFAULT 'Belum Diverifikasi',
  catatan_admin TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_sekolah (sekolah),
  INDEX idx_kecamatan (kecamatan),
  INDEX idx_status (status_verifikasi),
  INDEX idx_mapel (mapel),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Tabel Penilaian Juri (Likert 1-4, 6 kriteria)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS penilaian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pendaftar_id INT NOT NULL,
  juri_id INT NOT NULL,
  k1 INT NOT NULL COMMENT 'Substansi Pedagogis & Deep Learning (25%)',
  k2 INT NOT NULL COMMENT 'Dampak terhadap Pembelajaran (25%)',
  k3 INT NOT NULL COMMENT 'Kreativitas & Inovasi Gim (20%)',
  k4 INT NOT NULL COMMENT 'Interaktivitas & Teknis Offline (15%)',
  k5 INT NOT NULL COMMENT 'Kemudahan & Keberlanjutan (10%)',
  k6 INT NOT NULL COMMENT 'Kelengkapan Dokumen & Hak Cipta (5%)',
  skor_terbobot DECIMAL(5,2) NOT NULL COMMENT 'likert terbobot (skala 1-4)',
  skor_total DECIMAL(5,2) NOT NULL COMMENT 'konversi ke 100',
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_pendaftar_juri (pendaftar_id, juri_id),
  CONSTRAINT fk_nilai_pendaftar FOREIGN KEY (pendaftar_id) REFERENCES pendaftar(id) ON DELETE CASCADE,
  CONSTRAINT fk_nilai_juri FOREIGN KEY (juri_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- Tabel Pengaturan Aplikasi (kuota & batas waktu)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS pengaturan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  setting_value TEXT NULL,
  description VARCHAR(250) NULL,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO pengaturan (setting_key, setting_value, description) VALUES
  ('kuota', '100', 'Jumlah maksimal peserta'),
  ('tgl_buka', '2026-09-01', 'Tanggal buka pendaftaran'),
  ('tgl_tutup', '2026-10-31', 'Tanggal tutup pendaftaran'),
  ('informasi', 'Silakan baca juknis terlebih dahulu sebelum mendaftar.', 'Pesan informasi publik')
ON DUPLICATE KEY UPDATE setting_key = VALUES(setting_key);