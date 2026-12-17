-- =====================================================
-- TAMBAHAN: tabel kamera untuk menu "Kelola Kamera"
-- Jalankan pada database db_etilang yang SUDAH ada (data tilang tidak diubah).
-- Aman dijalankan berulang kali.
-- =====================================================
USE db_etilang;

CREATE TABLE IF NOT EXISTS kamera (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode        VARCHAR(40)  NOT NULL UNIQUE,      -- dipakai di tilang.id_kamera, tidak boleh diubah setelah dibuat
    nama        VARCHAR(100) NOT NULL,
    lokasi      VARCHAR(180) NOT NULL,
    koordinat   VARCHAR(100) NULL,                 -- format: latitude,longitude
    status      ENUM('Online','Offline') NOT NULL DEFAULT 'Online',
    keterangan  VARCHAR(255) NULL,
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL
) ENGINE=InnoDB;

INSERT IGNORE INTO kamera (kode, nama, lokasi, koordinat, status, created_at, updated_at) VALUES
('ETLE-001','Simpang Jl. Sudirman','Jl. Sudirman, Jayapura','-2.5330,140.7180','Online',NOW(),NOW()),
('ETLE-002','Jl. Ahmad Yani','Jl. Ahmad Yani, Jayapura','-2.5360,140.7040','Online',NOW(),NOW()),
('ETLE-003','Jl. Gatot Subroto','Jl. Gatot Subroto, Jayapura','-2.5400,140.7100','Offline',NOW(),NOW()),
('ETLE-004','Simpang Entrop','Jl. Entrop, Jayapura','-2.5700,140.6750','Online',NOW(),NOW());
