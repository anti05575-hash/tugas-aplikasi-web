<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Pengaturan khusus aplikasi E-TILANG.
 * Ubah daftar di sini (kamera, jenis pelanggaran, dst.) tanpa menyentuh kode controller.
 */
class Etilang extends BaseConfig
{
    public array $jenisKendaraan = ['Mobil', 'Sepeda Motor', 'Truk', 'Bus'];

    public array $statusList = ['Menunggu Bayar', 'Lunas', 'Diblokir'];

    /**
     * Jenis pelanggaran => pasal bawaan, denda bawaan, dan kendaraan yang umum terkait.
     * Nominal bersifat contoh/ilustrasi untuk prototipe, bukan acuan resmi.
     */
    public array $pelanggaran = [
        'Melanggar Marka'                   => ['pasal' => 'Pasal 287', 'denda' => 500000, 'kendaraan' => ['Mobil', 'Sepeda Motor', 'Truk', 'Bus']],
        'Melebihi Batas Kecepatan'          => ['pasal' => 'Pasal 287', 'denda' => 500000, 'kendaraan' => ['Mobil', 'Truk', 'Bus']],
        'Menerobos Lampu Merah'             => ['pasal' => 'Pasal 287', 'denda' => 500000, 'kendaraan' => ['Mobil', 'Sepeda Motor']],
        'Tidak Menggunakan Helm'            => ['pasal' => 'Pasal 291', 'denda' => 250000, 'kendaraan' => ['Sepeda Motor']],
        'Tidak Menggunakan Sabuk Pengaman'  => ['pasal' => 'Pasal 289', 'denda' => 250000, 'kendaraan' => ['Mobil', 'Truk', 'Bus']],
        'Menggunakan Ponsel'                => ['pasal' => 'Pasal 283', 'denda' => 750000, 'kendaraan' => ['Mobil', 'Sepeda Motor', 'Truk']],
    ];

    /** Perangkat kamera (simulasi). status: Online / Offline */
    public array $kamera = [
        ['kode' => 'ETLE-001', 'nama' => 'Simpang Jl. Sudirman', 'lokasi' => 'Jl. Sudirman, Jayapura',       'koordinat' => '-2.5330,140.7180', 'status' => 'Online'],
        ['kode' => 'ETLE-002', 'nama' => 'Jl. Ahmad Yani',       'lokasi' => 'Jl. Ahmad Yani, Jayapura',     'koordinat' => '-2.5360,140.7040', 'status' => 'Online'],
        ['kode' => 'ETLE-003', 'nama' => 'Jl. Gatot Subroto',    'lokasi' => 'Jl. Gatot Subroto, Jayapura',  'koordinat' => '-2.5400,140.7100', 'status' => 'Offline'],
        ['kode' => 'ETLE-004', 'nama' => 'Simpang Entrop',       'lokasi' => 'Jl. Entrop, Jayapura',         'koordinat' => '-2.5700,140.6750', 'status' => 'Online'],
    ];

    /** Maks. ukuran foto bukti (KB) */
    public int $maksFotoKB = 2048;
}
