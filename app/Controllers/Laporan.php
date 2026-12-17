<?php

namespace App\Controllers;

use App\Models\TilangModel;
use Config\Etilang;

class Laporan extends BaseController
{
    private function filter(): array
    {
        $g = $this->request->getGet();
        $f = ['dari' => (string) ($g['dari'] ?? ''), 'sampai' => (string) ($g['sampai'] ?? ''), 'status' => (string) ($g['status'] ?? '')];
        foreach (['dari', 'sampai'] as $k) {
            if ($f[$k] !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $f[$k])) {
                $f[$k] = '';
            }
        }
        if (! in_array($f['status'], config(Etilang::class)->statusList, true)) {
            $f['status'] = '';
        }

        return $f;
    }

    /** Rekap per kolom: pasal / jenis_pelanggaran / status / id_kamera */
    private function rekap(array $f, string $kolom): array
    {
        return (new TilangModel())->terapkanFilter($f)
            ->select("$kolom AS nama, COUNT(*) AS jumlah, AVG(denda) AS rata, SUM(denda) AS total")
            ->groupBy($kolom)->orderBy('jumlah', 'DESC')->findAll();
    }

    public function index()
    {
        $f   = $this->filter();
        $sum = (new TilangModel())->terapkanFilter($f)->select("COUNT(*) AS jumlah, COALESCE(SUM(denda),0) AS total,
            COALESCE(SUM(CASE WHEN status='Lunas' THEN denda END),0) AS terkumpul,
            COALESCE(SUM(CASE WHEN status<>'Lunas' THEN denda END),0) AS tunggakan")->first();

        return view('laporan/index', [
            'title' => 'Laporan & Statistik', 'heading' => 'Laporan & Statistik', 'f' => $f, 'sum' => $sum,
            'perPasal' => $this->rekap($f, 'pasal'), 'perJenis' => $this->rekap($f, 'jenis_pelanggaran'),
            'perStatus' => $this->rekap($f, 'status'), 'perKamera' => $this->rekap($f, 'COALESCE(id_kamera, \'Manual\')'),
            'statusList' => config(Etilang::class)->statusList,
        ]);
    }

    public function csv()
    {
        $f    = $this->filter();
        $rows = (new TilangModel())->terapkanFilter($f)->orderBy('tanggal_waktu')->findAll();
        $out  = fopen('php://temp', 'r+');
        fputcsv($out, ['No Register', 'No Polisi', 'Jenis Kendaraan', 'Pelanggaran', 'Pasal', 'Waktu', 'Lokasi', 'Denda', 'Status', 'Kode Bayar', 'Kamera'], ';');
        // awalan ' mencegah rumus Excel (CSV injection) pada sel yang diawali = + - @
        $aman = static fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;
        foreach ($rows as $r) {
            fputcsv($out, array_map($aman, [$r['no_register'], $r['no_polisi'], $r['jenis_kendaraan'], $r['jenis_pelanggaran'], $r['pasal'],
                $r['tanggal_waktu'], $r['lokasi'], $r['denda'], $r['status'], $r['kode_bayar'], $r['id_kamera']]), ';');
        }
        rewind($out);

        return $this->response->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan_tilang_' . date('Ymd_His') . '.csv"')
            ->setBody("\xEF\xBB\xBF" . stream_get_contents($out));
    }
}
