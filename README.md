# E-TILANG — Sistem Manajemen Tilang Elektronik

Aplikasi web **CodeIgniter 4 + MySQL/MariaDB** (prototipe akademik): dashboard, pengelolaan data tilang, bukti foto,
panel kamera (simulasi), laporan, manajemen pengguna dengan hak akses, dan portal masyarakat untuk cek tilang.

> Ini prototipe pembelajaran, bukan sistem ETLE resmi. Streaming kamera, deteksi AI, dan pembayaran bank sungguhan
> belum terhubung. Nominal denda dan pasal hanya contoh. Data dalam database adalah data fiktif.

## Cara menjalankan (4 langkah)

**Kebutuhan:** PHP 8.2+ (ekstensi `mysqli`, `intl`, `mbstring` aktif) dan MySQL/MariaDB (XAMPP sudah cukup).
Composer **tidak wajib**: folder `vendor/` sudah disertakan.

1. **Nyalakan MySQL** (XAMPP Control Panel > Start pada MySQL).
2. **Impor database** lewat HeidiSQL: sambungkan ke server, lalu `File > Run SQL file...` dan pilih `database/db_etilang.sql`.
   Aman diimpor berkali-kali (data tidak digandakan).
3. **Periksa `.env`** (sudah terisi bawaan XAMPP: user `root`, password kosong, database `db_etilang`). Ubah bila berbeda.
4. **Jalankan** di terminal pada folder project:
   ```
   php spark serve
   ```
   Buka **http://localhost:8080**

Jika port 8080 dipakai: `php spark serve --port 8081`, lalu ubah `app.baseURL` di `.env` menjadi `http://localhost:8081/`.

## Akun demo

| Email | Password | Peran |
|---|---|---|
| admin@etilang.go.id | password | Admin |
| petugas@etilang.go.id | password | Petugas |

**Segera ganti password** lewat menu *Profil Saya* sebelum dipakai selain di komputer sendiri.

## Hak akses

| Fitur | Admin | Petugas |
|---|---|---|
| Dashboard, laporan, kamera, portal | ya | ya |
| Tambah / ubah tilang, ubah status, cetak surat | ya | ya |
| Hapus tilang | ya | tidak |
| Kelola pengguna (tambah/ubah/hapus akun) | ya | tidak |
| Profil sendiri (ganti nama & password) | ya | ya |

## Fitur

- **Dashboard**: kartu ringkasan, denda terkumpul & tunggakan, grafik 7 hari dan jenis pelanggaran (dari database), tilang terbaru.
- **Data Tilang**: cari, filter status/tanggal, halaman bernomor; tambah/ubah/detail/hapus; nomor register & kode bayar otomatis;
  pasal dan denda terisi otomatis dari jenis pelanggaran; validasi lengkap; ubah status cepat; cetak surat tilang.
- **Bukti foto**: unggah JPG/PNG/WEBP (maks. 2 MB, isi file diperiksa) disimpan di `writable/uploads` dan hanya bisa dilihat setelah login.
- **Kamera ETLE (simulasi)**: status perangkat, statistik tangkapan dari database, tombol *Simulasi tangkapan*.
- **Laporan**: filter tanggal & status; rekap per pasal, jenis pelanggaran, status, dan kamera; cetak dan ekspor CSV.
- **Portal masyarakat** (`/cek-tilang`, tanpa login): cek status dengan nomor register + nomor polisi, dibatasi 10 percobaan/menit.

## Keamanan yang sudah ada

Password di-hash (bcrypt) · CSRF aktif di semua form · hapus/ubah hanya lewat POST · sesi diganti baru saat login/logout ·
pembatas percobaan login (10/menit) · pemeriksaan hak akses di server · keluaran di-escape (anti-XSS) ·
unggahan foto divalidasi dan disimpan di luar folder publik · ekspor CSV aman dari injeksi rumus.

## Struktur

```
app/Config/Etilang.php   daftar kamera, jenis pelanggaran + pasal/denda bawaan (ubah di sini)
app/Config/Routes.php    semua rute dan pembagian hak akses
app/Controllers          Auth, Dashboard, Tilang, Kamera, Laporan, Pengguna, Profil, PublicCek
app/Filters              AuthFilter (wajib login), RoleFilter (pembatas peran)
app/Models               AdminModel, TilangModel
app/Views                tampilan (layouts, tilang, laporan, ...)
database/db_etilang.sql  skema + data contoh
public/                  folder yang diakses web (assets CSS/JS)
writable/                cache, log, sesi, unggahan
```

## Catatan teknis

- **Folder `vendor/`** berisi CodeIgniter 4.7.6 (file resmi) beserta pemuat kelas ringan agar aplikasi langsung jalan tanpa Composer.
  Jika Composer terpasang, Anda boleh menggantinya dengan versi resmi: hapus folder `vendor`, lalu jalankan `composer install`.
- Mode bawaan adalah `development` (galat tampil lengkap, ada toolbar debug). Untuk penggunaan sebenarnya ubah
  `CI_ENVIRONMENT = production` di `.env`.
- Jika memakai Apache (bukan `spark serve`), arahkan document root ke folder `public/`.
- Hash password pada SQL versi sebelumnya tidak cocok dengan kata `password` sehingga akun demo tidak bisa login.
  `db_etilang.sql` ini sudah memperbaikinya, termasuk untuk database lama saat diimpor ulang.

## Jika terjadi masalah

| Gejala | Penyebab / solusi |
|---|---|
| `php` tidak dikenali | Tambahkan folder PHP ke PATH, lalu buka terminal baru |
| Pesan soal ekstensi `intl` | Di `php.ini`, hapus tanda `;` pada `extension=intl`, lalu jalankan ulang |
| `Unable to connect to the database` / `Access denied` | MySQL belum menyala, atau user/password di `.env` belum sesuai |
| `Unknown database 'db_etilang'` | Impor `database/db_etilang.sql` |
| Halaman tampil tanpa gaya | Perlu internet (Bootstrap, ikon, Chart.js dimuat dari CDN) |
| Tidak bisa login | Impor ulang `database/db_etilang.sql` (memperbaiki hash akun demo) |
