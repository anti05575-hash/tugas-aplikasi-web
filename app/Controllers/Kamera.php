<?php

namespace App\Controllers;

use App\Models\KameraModel;
use App\Models\TilangModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Etilang;

/**
 * Kamera ETLE.
 * Semua pengguna: melihat daftar dan menjalankan simulasi tangkapan.
 * Admin saja: tambah, ubah, hapus, dan ubah status kamera.
 */
class Kamera extends BaseController
{
    private KameraModel $m;

    public function __construct()
    {
        $this->m = new KameraModel();
    }

    private function cari(int $id): array
    {
        return $this->m->find($id) ?? throw PageNotFoundException::forPageNotFound('Kamera tidak ditemukan.');
    }

    // ------------------------------------------------------------------ daftar
    public function index()
    {
        $stats = [];
        foreach (db_connect()->query("SELECT id_kamera, COUNT(*) AS total, COALESCE(SUM(DATE(tanggal_waktu) = CURDATE()), 0) AS hari_ini,
                MAX(tanggal_waktu) AS terakhir FROM tilang WHERE id_kamera IS NOT NULL GROUP BY id_kamera")->getResultArray() as $r) {
            $stats[$r['id_kamera']] = $r;
        }

        return view('kamera/index', ['title' => 'Kamera ETLE', 'heading' => 'Kamera ETLE', 'cameras' => $this->m->orderBy('kode')->findAll(), 'stats' => $stats]);
    }

    // ------------------------------------------------------------------ form (admin)
    private function form(?array $item)
    {
        return view('kamera/form', ['title' => $item ? 'Ubah Kamera' : 'Tambah Kamera', 'heading' => $item ? 'Ubah Kamera' : 'Tambah Kamera', 'item' => $item, 'kodeBaru' => $this->m->kodeBaru()]);
    }

    public function tambah()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        return $this->form($this->cari($id));
    }

    private function simpanData(?array $lama)
    {
        $p  = $this->request->getPost();
        $in = [
            'kode'       => strtoupper(trim((string) ($p['kode'] ?? ''))),
            'nama'       => trim((string) ($p['nama'] ?? '')),
            'lokasi'     => trim((string) ($p['lokasi'] ?? '')),
            'koordinat'  => trim((string) ($p['koordinat'] ?? '')),
            'status'     => (string) ($p['status'] ?? ''),
            'keterangan' => trim((string) ($p['keterangan'] ?? '')),
        ];
        $rules = [
            'nama'       => ['label' => 'Nama kamera', 'rules' => 'required|max_length[100]'],
            'lokasi'     => ['label' => 'Lokasi', 'rules' => 'required|max_length[180]'],
            'koordinat'  => ['label' => 'Koordinat', 'rules' => 'permit_empty|max_length[100]'],
            'status'     => ['label' => 'Status', 'rules' => 'required|in_list[Online,Offline]'],
            'keterangan' => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[255]'],
        ];
        if (! $lama) { // kode hanya diisi saat membuat; setelah itu tetap
            $rules['kode'] = ['label' => 'Kode kamera', 'rules' => 'required|max_length[40]|alpha_dash|is_unique[kamera.kode]'];
        }
        $err = $this->validateData($in, $rules) ? [] : $this->validator->getErrors();
        if ($in['koordinat'] !== '' && ! preg_match('/^-?\d{1,3}(\.\d+)?,\s?-?\d{1,3}(\.\d+)?$/', $in['koordinat'])) {
            $err['koordinat'] = 'Format koordinat: latitude,longitude. Contoh: -2.5330,140.7180';
        }
        if ($err) {
            return redirect()->back()->withInput()->with('errors', $err);
        }

        $data = ['nama' => $in['nama'], 'lokasi' => $in['lokasi'], 'koordinat' => $in['koordinat'] ?: null, 'status' => $in['status'], 'keterangan' => $in['keterangan'] ?: null];
        if ($lama) {
            $this->m->update($lama['id'], $data);
            $pesan = "Kamera {$lama['kode']} diperbarui.";
        } else {
            $this->m->insert($data + ['kode' => $in['kode']]);
            $pesan = "Kamera {$in['kode']} ditambahkan.";
        }

        return redirect()->to('kamera')->with('success', $pesan);
    }

    public function simpan()
    {
        return $this->simpanData(null);
    }

    public function update(int $id)
    {
        return $this->simpanData($this->cari($id));
    }

    /** Ganti status Online <-> Offline */
    public function status(int $id)
    {
        $k    = $this->cari($id);
        $baru = $k['status'] === 'Online' ? 'Offline' : 'Online';
        $this->m->update($id, ['status' => $baru]);

        return redirect()->to('kamera')->with('success', "Kamera {$k['kode']} sekarang {$baru}.");
    }

    public function hapus(int $id)
    {
        $k = $this->cari($id);
        $n = $this->m->jumlahTilang($k['kode']);
        if ($n > 0) {
            return redirect()->to('kamera')->with('error', "Kamera {$k['kode']} sudah dipakai {$n} data tilang dan tidak bisa dihapus. Ubah statusnya menjadi Offline saja.");
        }
        $this->m->delete($id);

        return redirect()->to('kamera')->with('success', "Kamera {$k['kode']} dihapus.");
    }

    // ------------------------------------------------------------------ simulasi (semua pengguna)
    /** Membuat satu data tilang contoh seolah-olah ditangkap kamera */
    public function simulasi(string $kode)
    {
        $cam = $this->m->where('kode', $kode)->first();
        if (! $cam) {
            return redirect()->to('kamera')->with('error', 'Kamera tidak ditemukan.');
        }
        if ($cam['status'] !== 'Online') {
            return redirect()->to('kamera')->with('error', "Kamera {$kode} sedang offline, tidak dapat menangkap pelanggaran.");
        }

        $cfg   = config(Etilang::class);
        $nama  = array_rand($cfg->pelanggaran);
        $p     = $cfg->pelanggaran[$nama];
        $huruf = 'ABCDEFGHJKLMNPRSTUVWXYZ';
        $t     = new TilangModel();
        $t->insert([
            'no_register' => $t->nomorRegisterBaru(),
            'no_polisi'   => 'PA ' . random_int(1000, 9999) . ' ' . $huruf[random_int(0, 22)] . $huruf[random_int(0, 22)],
            'jenis_kendaraan' => $p['kendaraan'][array_rand($p['kendaraan'])],
            'jenis_pelanggaran' => $nama, 'pasal' => $p['pasal'], 'tanggal_waktu' => date('Y-m-d H:i:s'),
            'lokasi' => $cam['lokasi'], 'denda' => $p['denda'], 'status' => 'Menunggu Bayar',
            'kode_bayar' => TilangModel::kodeBayarBaru(), 'id_kamera' => $kode, 'koordinat' => $cam['koordinat'],
        ]);

        return redirect()->to('tilang/detail/' . $t->getInsertID())->with('success', "Simulasi berhasil: {$nama} tertangkap kamera {$kode}.");
    }
}
