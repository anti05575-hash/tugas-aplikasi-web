-- =====================================================
-- E-TILANG - Sistem Manajemen Tilang Elektronik
-- Database : db_etilang  (MySQL / MariaDB)
-- Cara pakai di HeidiSQL: File > Run SQL file... lalu pilih file ini.
-- Aman dijalankan ulang: data tidak digandakan (kolom no_register & email unik).
-- =====================================================
CREATE DATABASE IF NOT EXISTS db_etilang CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_etilang;

CREATE TABLE IF NOT EXISTS admin (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('admin','petugas') NOT NULL DEFAULT 'admin',
    created_at  DATETIME NULL,
    updated_at  DATETIME NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tilang (
    id                 INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    no_register        VARCHAR(30)  NOT NULL UNIQUE,
    no_polisi          VARCHAR(20)  NOT NULL,
    jenis_kendaraan    VARCHAR(40)  NOT NULL,
    jenis_pelanggaran  VARCHAR(120) NOT NULL,
    pasal              VARCHAR(60)  NOT NULL,
    tanggal_waktu      DATETIME     NOT NULL,
    lokasi             VARCHAR(180) NOT NULL,
    denda              INT UNSIGNED NOT NULL DEFAULT 0,
    status             ENUM('Menunggu Bayar','Lunas','Diblokir') NOT NULL DEFAULT 'Menunggu Bayar',
    kode_bayar         VARCHAR(60)  NULL,
    id_kamera          VARCHAR(40)  NULL,
    koordinat          VARCHAR(100) NULL,
    bukti_foto         TEXT NULL,
    created_at         DATETIME NULL,
    updated_at         DATETIME NULL,
    INDEX idx_polisi (no_polisi),
    INDEX idx_status (status),
    INDEX idx_tanggal (tanggal_waktu)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- AKUN DEMO (ubah password setelah login pertama!)
--   admin@etilang.go.id    / password   (admin)
--   petugas@etilang.go.id  / password   (petugas)
-- ---------------------------------------------------------------
INSERT IGNORE INTO admin (id,nama,email,password,role,created_at,updated_at) VALUES
(1,'Administrator','admin@etilang.go.id','$2y$10$SJvl95IuyABwu7SeSmzYeez6YRQXHXkghasUfQHRzVp4XW26mpqMi','admin',NOW(),NOW()),
(2,'Petugas Lapangan','petugas@etilang.go.id','$2y$10$SJvl95IuyABwu7SeSmzYeez6YRQXHXkghasUfQHRzVp4XW26mpqMi','petugas',NOW(),NOW());

-- Perbaikan untuk database yang sudah telanjur diimpor dari versi lama:
-- hash password lama tidak cocok dengan kata "password", sehingga login tidak bisa.
UPDATE admin SET password = '$2y$10$SJvl95IuyABwu7SeSmzYeez6YRQXHXkghasUfQHRzVp4XW26mpqMi'
 WHERE id IN (1,2) AND password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';

-- ---------------------------------------------------------------
-- DATA CONTOH (fiktif). Tanggal dibuat relatif terhadap hari ini
-- supaya grafik 7 hari di dashboard langsung terisi.
-- ---------------------------------------------------------------
INSERT IGNORE INTO tilang (no_register,no_polisi,jenis_kendaraan,jenis_pelanggaran,pasal,tanggal_waktu,lokasi,denda,status,kode_bayar,id_kamera,koordinat,created_at,updated_at) VALUES
('TLG20260001','PA 1234 AB','Mobil','Melanggar Marka','Pasal 287','2026-11-12 08:15:00','Jl. Sudirman, Jayapura',500000,'Lunas','BRIVA987654321','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260002','PA 5678 CD','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291','2026-11-13 09:30:00','Jl. Ahmad Yani, Jayapura',250000,'Menunggu Bayar','BRIVA987654322','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260003','PA 4321 EF','Mobil','Melebihi Batas Kecepatan','Pasal 287','2026-11-14 13:20:00','Jl. Entrop, Jayapura',500000,'Diblokir','BRIVA987654323','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260004','PA 8899 GH','Sepeda Motor','Menerobos Lampu Merah','Pasal 287','2026-11-14 16:45:00','Jl. Gatot Subroto, Jayapura',500000,'Menunggu Bayar','BRIVA987654324','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260005','PA 9913 BE','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 13 DAY), INTERVAL '18:30:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Menunggu Bayar','BRIVA899043173012','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260006','PA 7703 ZG','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 13 DAY), INTERVAL '19:01:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',250000,'Menunggu Bayar','BRIVA344187020266','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260007','PA 7368 MH','Truk','Melebihi Batas Kecepatan','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 12 DAY), INTERVAL '06:01:00' HOUR_SECOND),'Jl. Entrop, Jayapura',500000,'Menunggu Bayar','BRIVA911613553646','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260008','PA 9347 BX','Truk','Tidak Menggunakan Sabuk Pengaman','Pasal 289',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 12 DAY), INTERVAL '15:42:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',250000,'Lunas','BRIVA446007389727','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260009','PA 1920 JG','Mobil','Menerobos Lampu Merah','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 11 DAY), INTERVAL '12:55:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',500000,'Diblokir','BRIVA767558447289','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260010','PA 3061 UU','Sepeda Motor','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 11 DAY), INTERVAL '06:03:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Menunggu Bayar','BRIVA337970183964','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260011','PA 9907 LD','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 11 DAY), INTERVAL '06:26:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',250000,'Lunas','BRIVA605545461364','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260012','PA 4926 CE','Truk','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 11 DAY), INTERVAL '10:22:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Menunggu Bayar','BRIVA936691998738','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260013','PA 7390 ZB','Mobil','Menerobos Lampu Merah','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 10 DAY), INTERVAL '08:36:00' HOUR_SECOND),'Jl. Entrop, Jayapura',500000,'Diblokir','BRIVA671265670511','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260014','PA 1545 VF','Sepeda Motor','Menggunakan Ponsel','Pasal 283',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 10 DAY), INTERVAL '06:44:00' HOUR_SECOND),'Jl. Entrop, Jayapura',750000,'Menunggu Bayar','BRIVA984845511112','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260015','PA 3685 CK','Mobil','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 10 DAY), INTERVAL '07:04:00' HOUR_SECOND),'Jl. Entrop, Jayapura',500000,'Lunas','BRIVA698818479866','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260016','PA 9037 LX','Mobil','Tidak Menggunakan Sabuk Pengaman','Pasal 289',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 10 DAY), INTERVAL '17:25:00' HOUR_SECOND),'Jl. Gatot Subroto, Jayapura',250000,'Menunggu Bayar','BRIVA207498614793','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260017','PA 4839 EW','Sepeda Motor','Menerobos Lampu Merah','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 9 DAY), INTERVAL '12:25:00' HOUR_SECOND),'Jl. Gatot Subroto, Jayapura',500000,'Menunggu Bayar','BRIVA987441112121','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260018','PA 3529 ZB','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 9 DAY), INTERVAL '12:15:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',250000,'Lunas','BRIVA174403612505','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260019','PA 4577 YS','Mobil','Melebihi Batas Kecepatan','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 8 DAY), INTERVAL '14:58:00' HOUR_SECOND),'Jl. Entrop, Jayapura',500000,'Lunas','BRIVA885871938241','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260020','PA 4471 DE','Truk','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 8 DAY), INTERVAL '08:02:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',500000,'Menunggu Bayar','BRIVA787040851752','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260021','PA 3688 TB','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 8 DAY), INTERVAL '13:34:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',250000,'Lunas','BRIVA555764947632','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260022','PA 9972 AK','Truk','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 7 DAY), INTERVAL '09:43:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Lunas','BRIVA583285845471','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260023','PA 5194 JX','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 7 DAY), INTERVAL '19:37:00' HOUR_SECOND),'Jl. Gatot Subroto, Jayapura',250000,'Lunas','BRIVA623254179686','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260024','PA 1931 BW','Mobil','Tidak Menggunakan Sabuk Pengaman','Pasal 289',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 7 DAY), INTERVAL '08:38:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Menunggu Bayar','BRIVA354676946727','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260025','PA 1460 WZ','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '09:29:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Lunas','BRIVA204353251930','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260026','PA 1017 BY','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '18:37:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',250000,'Diblokir','BRIVA980206445599','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260027','PA 6797 DS','Sepeda Motor','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 6 DAY), INTERVAL '18:41:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Lunas','BRIVA309886211703','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260028','PA 2648 XS','Sepeda Motor','Menggunakan Ponsel','Pasal 283',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '11:52:00' HOUR_SECOND),'Jl. Gatot Subroto, Jayapura',750000,'Menunggu Bayar','BRIVA342524021156','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260029','PA 5929 UH','Truk','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '16:36:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Diblokir','BRIVA744453838301','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260030','PA 8904 KH','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 5 DAY), INTERVAL '13:47:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Menunggu Bayar','BRIVA630179517361','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260031','PA 4815 VY','Truk','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '18:02:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Menunggu Bayar','BRIVA396808441744','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260032','PA 2944 FM','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 4 DAY), INTERVAL '13:56:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Menunggu Bayar','BRIVA568104492711','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260033','PA 3152 UN','Mobil','Melebihi Batas Kecepatan','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '16:04:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Lunas','BRIVA652036771865','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260034','PA 6985 XS','Mobil','Menggunakan Ponsel','Pasal 283',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '15:22:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',750000,'Menunggu Bayar','BRIVA808112813261','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260035','PA 1445 AM','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 3 DAY), INTERVAL '11:23:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Lunas','BRIVA749575157472','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260036','PA 7734 UC','Truk','Tidak Menggunakan Sabuk Pengaman','Pasal 289',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 2 DAY), INTERVAL '17:00:00' HOUR_SECOND),'Jl. Gatot Subroto, Jayapura',250000,'Menunggu Bayar','BRIVA672233175767','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260037','PA 9766 DN','Truk','Melanggar Marka','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '06:44:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',500000,'Menunggu Bayar','BRIVA556593249027','ETLE-002','-2.5360,140.7040',NOW(),NOW()),
('TLG20260038','PA 4344 BR','Mobil','Melebihi Batas Kecepatan','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '18:40:00' HOUR_SECOND),'Jl. Entrop, Jayapura',500000,'Menunggu Bayar','BRIVA264263762259','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260039','PA 6805 US','Sepeda Motor','Menerobos Lampu Merah','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '08:23:00' HOUR_SECOND),'Jl. Sudirman, Jayapura',500000,'Menunggu Bayar','BRIVA945185308960','ETLE-001','-2.5330,140.7180',NOW(),NOW()),
('TLG20260040','PA 5514 KP','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 1 DAY), INTERVAL '18:31:00' HOUR_SECOND),'Jl. Entrop, Jayapura',250000,'Menunggu Bayar','BRIVA440531929364','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260041','PA 8993 MZ','Truk','Melebihi Batas Kecepatan','Pasal 287',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '15:03:00' HOUR_SECOND),'Jl. Entrop, Jayapura',500000,'Menunggu Bayar','BRIVA494770204485','ETLE-004','-2.5700,140.6750',NOW(),NOW()),
('TLG20260042','PA 4001 YH','Mobil','Menggunakan Ponsel','Pasal 283',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '13:43:00' HOUR_SECOND),'Jl. Gatot Subroto, Jayapura',750000,'Menunggu Bayar','BRIVA169588026962','ETLE-003','-2.5400,140.7100',NOW(),NOW()),
('TLG20260043','PA 4180 SL','Sepeda Motor','Tidak Menggunakan Helm','Pasal 291',DATE_ADD(DATE_SUB(CURDATE(), INTERVAL 0 DAY), INTERVAL '17:44:00' HOUR_SECOND),'Jl. Ahmad Yani, Jayapura',250000,'Menunggu Bayar','BRIVA381288239722','ETLE-002','-2.5360,140.7040',NOW(),NOW());
