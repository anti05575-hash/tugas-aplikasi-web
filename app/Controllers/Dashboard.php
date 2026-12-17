<?php

namespace App\Controllers;

use App\Models\TilangModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $stats = $db->query("SELECT COUNT(*) AS total,
                COALESCE(SUM(status = 'Menunggu Bayar'), 0) AS menunggu,
                COALESCE(SUM(status = 'Lunas'), 0)          AS lunas,
                COALESCE(SUM(status = 'Diblokir'), 0)       AS diblokir,
                COALESCE(SUM(CASE WHEN status = 'Lunas' THEN denda END), 0) AS terkumpul,
                COALESCE(SUM(CASE WHEN status <> 'Lunas' THEN denda END), 0) AS tunggakan
            FROM tilang")->getRowArray();

        // tren 7 hari terakhir (hari tanpa data tetap tampil 0)
        $perHari = [];
        foreach ($db->query('SELECT DATE(tanggal_waktu) AS tgl, COUNT(*) AS jml FROM tilang
                WHERE tanggal_waktu >= CURDATE() - INTERVAL 6 DAY GROUP BY DATE(tanggal_waktu)')->getResultArray() as $r) {
            $perHari[$r['tgl']] = (int) $r['jml'];
        }
        $hari = ['', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $trend = ['labels' => [], 'data' => []];
        for ($i = 6; $i >= 0; $i--) {
            $t                = strtotime("-$i day");
            $trend['labels'][] = $hari[(int) date('N', $t)] . ' ' . date('d/m', $t);
            $trend['data'][]   = $perHari[date('Y-m-d', $t)] ?? 0;
        }

        $jenis = $db->query('SELECT jenis_pelanggaran AS nama, COUNT(*) AS jumlah FROM tilang
                GROUP BY jenis_pelanggaran ORDER BY jumlah DESC LIMIT 6')->getResultArray();

        return view('dashboard/index', [
            'title'  => 'Dashboard', 'heading' => 'Dashboard',
            'stats'  => $stats, 'trend' => $trend, 'jenis' => $jenis,
            'recent' => (new TilangModel())->orderBy('tanggal_waktu', 'DESC')->findAll(7),
        ]);
    }
}
