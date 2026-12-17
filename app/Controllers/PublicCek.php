<?php

namespace App\Controllers;

use App\Models\TilangModel;

/** Portal masyarakat: cek status tilang tanpa login */
class PublicCek extends BaseController
{
    public function index()
    {
        $item = null;
        $cari = false;
        $info = null;
        if (strtoupper($this->request->getMethod()) === 'POST') {
            // batasi 10 pencarian per menit per IP agar nomor register tidak bisa ditebak massal
            if (! service('throttler')->check('cek_' . md5($this->request->getIPAddress()), 10, MINUTE)) {
                $info = 'Terlalu banyak pencarian. Mohon tunggu sebentar.';
            } else {
                $cari = true;
                $reg  = strtoupper(trim((string) $this->request->getPost('no_register')));
                $pol  = normalisasi_plat((string) $this->request->getPost('no_polisi'));
                $item = ($reg !== '' && $pol !== '') ? (new TilangModel())->where('no_register', $reg)->where('no_polisi', $pol)->first() : null;
            }
        }

        return view('public/cek', ['item' => $item, 'searched' => $cari, 'info' => $info]);
    }
}
