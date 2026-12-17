<?php

namespace App\Controllers;

use App\Models\KameraModel;
use App\Models\TilangModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use Config\Etilang;

class Tilang extends BaseController
{
    private TilangModel $m;
    private Etilang $cfg;
    private const DIR_BUKTI = WRITEPATH . 'uploads/bukti/';
    private const MIME_FOTO = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function __construct()
    {
        $this->m   = new TilangModel();
        $this->cfg = config(Etilang::class);
    }

    private function cari(int $id): array
    {
        return $this->m->find($id) ?? throw PageNotFoundException::forPageNotFound('Data tilang tidak ditemukan.');
    }

    // ------------------------------------------------------------------ daftar
    public function index()
    {
        $f = ['q' => trim((string) $this->request->getGet('q')), 'status' => (string) $this->request->getGet('status'),
              'dari' => (string) $this->request->getGet('dari'), 'sampai' => (string) $this->request->getGet('sampai')];
        if (! in_array($f['status'], $this->cfg->statusList, true)) {
            $f['status'] = '';
        }
        $this->m->terapkanFilter($f)->orderBy('tanggal_waktu', 'DESC')->orderBy('id', 'DESC');

        return view('tilang/index', [
            'title' => 'Data Tilang', 'heading' => 'Data Tilang', 'data' => $this->m->paginate(10),
            'pager' => $this->m->pager->only(['q', 'status', 'dari', 'sampai']), 'f' => $f, 'statusList' => $this->cfg->statusList,
            'total' => $this->m->pager->getTotal(),
        ]);
    }

    // ------------------------------------------------------------------ form
    private function form(?array $item)
    {
        return view('tilang/form', [
            'title' => $item ? 'Edit Data Tilang' : 'Tambah Data Tilang', 'heading' => $item ? 'Edit Data Tilang' : 'Tambah Data Tilang',
            'item'  => $item, 'cfg' => $this->cfg, 'kamera' => (new KameraModel())->orderBy('kode')->findAll(), 'noBaru' => $this->m->nomorRegisterBaru(), 'kodeBaru' => TilangModel::kodeBayarBaru(),
        ]);
    }

    public function tambah()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        return $this->form($this->cari($id));
    }

    // ------------------------------------------------------------------ simpan
    /** Validasi + susun data. Mengembalikan [data, errors]. */
    private function olahInput(?array $lama): array
    {
        $r    = $this->request;
        $kode = array_column((new KameraModel())->findAll(), 'kode');
        $in   = [
            'no_register'       => strtoupper(trim((string) $r->getPost('no_register'))),
            'no_polisi'         => normalisasi_plat((string) $r->getPost('no_polisi')),
            'jenis_kendaraan'   => (string) $r->getPost('jenis_kendaraan'),
            'jenis_pelanggaran' => (string) $r->getPost('jenis_pelanggaran'),
            'pasal'             => trim((string) $r->getPost('pasal')),
            'lokasi'            => trim((string) $r->getPost('lokasi')),
            'denda'             => trim((string) $r->getPost('denda')),
            'status'            => (string) $r->getPost('status'),
            'kode_bayar'        => trim((string) $r->getPost('kode_bayar')),
            'id_kamera'         => (string) $r->getPost('id_kamera'),
            'koordinat'         => trim((string) $r->getPost('koordinat')),
            'bukti_url'         => trim((string) $r->getPost('bukti_url')),
        ];
        $idSql = $lama ? ',id,' . (int) $lama['id'] : '';
        $ok    = $this->validateData($in, [
            'no_register'       => ['label' => 'Nomor register', 'rules' => "required|max_length[30]|alpha_numeric|is_unique[tilang.no_register{$idSql}]"],
            'no_polisi'         => ['label' => 'Nomor polisi', 'rules' => 'required|max_length[20]'],
            'jenis_kendaraan'   => ['label' => 'Jenis kendaraan', 'rules' => 'required|in_list[' . implode(',', $this->cfg->jenisKendaraan) . ']'],
            'jenis_pelanggaran' => ['label' => 'Jenis pelanggaran', 'rules' => 'required|in_list[' . implode(',', array_keys($this->cfg->pelanggaran)) . ']'],
            'pasal'             => ['label' => 'Pasal', 'rules' => 'required|max_length[60]'],
            'lokasi'            => ['label' => 'Lokasi', 'rules' => 'required|max_length[180]'],
            'denda'             => ['label' => 'Denda', 'rules' => 'required|is_natural|less_than_equal_to[100000000]'],
            'status'            => ['label' => 'Status', 'rules' => 'required|in_list[' . implode(',', $this->cfg->statusList) . ']'],
            'kode_bayar'        => ['label' => 'Kode pembayaran', 'rules' => 'permit_empty|max_length[60]|alpha_numeric_punct'],
            'id_kamera'         => ['label' => 'ID kamera', 'rules' => $kode ? 'permit_empty|in_list[' . implode(',', $kode) . ']' : 'permit_empty|max_length[0]'],
            'koordinat'         => ['label' => 'Koordinat', 'rules' => 'permit_empty|max_length[100]'],
            'bukti_url'         => ['label' => 'URL bukti foto', 'rules' => 'permit_empty|max_length[500]|valid_url_strict[https]'],
        ]);
        $err = $ok ? [] : $this->validator->getErrors();

        // pemeriksaan yang lebih mudah ditulis manual
        if (empty($err['no_polisi']) && ! preg_match('/^[A-Z]{1,2} \d{1,4}( [A-Z]{1,3})?$/', $in['no_polisi'])) {
            $err['no_polisi'] = 'Format nomor polisi tidak valid. Contoh: PA 1234 AB.';
        }
        if ($in['koordinat'] !== '' && ! preg_match('/^-?\d{1,3}(\.\d+)?,\s?-?\d{1,3}(\.\d+)?$/', $in['koordinat'])) {
            $err['koordinat'] = 'Format koordinat: latitude,longitude. Contoh: -2.5330,140.7180';
        }
        $dt = null;
        foreach (['Y-m-d\TH:i', 'Y-m-d\TH:i:s', 'Y-m-d H:i:s', 'Y-m-d H:i'] as $fmt) {
            $dt = \DateTime::createFromFormat($fmt, (string) $r->getPost('tanggal_waktu'));
            if ($dt) {
                break;
            }
        }
        if (! $dt) {
            $err['tanggal_waktu'] = 'Tanggal & waktu wajib diisi dengan format yang benar.';
        } elseif ($dt->getTimestamp() > time() + 600) {
            $err['tanggal_waktu'] = 'Tanggal & waktu tidak boleh di masa depan.';
        }

        // foto bukti (unggahan dicek manual: ukuran, jenis, dan isi gambar)
        $simpanFoto = null;
        $file       = $r->getFile('bukti');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $file->isValid()) {
                $err['bukti'] = 'Unggah foto gagal: ' . $file->getErrorString();
            } elseif ($file->getSize() > $this->cfg->maksFotoKB * 1024) {
                $err['bukti'] = 'Ukuran foto maksimal ' . $this->cfg->maksFotoKB / 1024 . ' MB.';
            } elseif (! isset(self::MIME_FOTO[$file->getMimeType()]) || @getimagesize($file->getTempName()) === false) {
                $err['bukti'] = 'File harus berupa gambar JPG, PNG, atau WEBP yang valid.';
            } else {
                $simpanFoto = $file;
            }
        }
        if ($err) {
            return [[], $err];
        }

        $lamaFoto = $lama['bukti_foto'] ?? null;
        $bukti    = $lamaFoto;
        if ($simpanFoto) {
            $nama = bin2hex(random_bytes(16)) . '.' . self::MIME_FOTO[$simpanFoto->getMimeType()];
            $simpanFoto->move(self::DIR_BUKTI, $nama);
            $bukti = $nama;
        } elseif ($in['bukti_url'] !== '') {
            $bukti = $in['bukti_url'];
        } elseif ($r->getPost('hapus_bukti')) {
            $bukti = null;
        }
        if ($lamaFoto && $lamaFoto !== $bukti) {
            $this->hapusFile($lamaFoto);
        }

        $data = [
            'no_register' => $in['no_register'], 'no_polisi' => $in['no_polisi'], 'jenis_kendaraan' => $in['jenis_kendaraan'],
            'jenis_pelanggaran' => $in['jenis_pelanggaran'], 'pasal' => $in['pasal'], 'tanggal_waktu' => $dt->format('Y-m-d H:i:s'),
            'lokasi' => $in['lokasi'], 'denda' => (int) $in['denda'], 'status' => $in['status'],
            'kode_bayar' => $in['kode_bayar'] !== '' ? $in['kode_bayar'] : TilangModel::kodeBayarBaru(),
            'id_kamera' => $in['id_kamera'] ?: null, 'koordinat' => $in['koordinat'] ?: null, 'bukti_foto' => $bukti,
        ];

        return [$data, []];
    }

    private function hapusFile(?string $nama): void
    {
        if ($nama && preg_match('/^[a-f0-9]{16,40}\.(jpg|png|webp)$/', $nama) && is_file(self::DIR_BUKTI . $nama)) {
            @unlink(self::DIR_BUKTI . $nama);
        }
    }

    public function simpan()
    {
        [$data, $err] = $this->olahInput(null);
        if ($err) {
            return redirect()->back()->withInput()->with('errors', $err);
        }
        $this->m->insert($data);

        return redirect()->to('tilang/detail/' . $this->m->getInsertID())->with('success', 'Data tilang berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $lama         = $this->cari($id);
        [$data, $err] = $this->olahInput($lama);
        if ($err) {
            return redirect()->back()->withInput()->with('errors', $err);
        }
        $this->m->update($id, $data);

        return redirect()->to('tilang/detail/' . $id)->with('success', 'Data tilang berhasil diperbarui.');
    }

    // ------------------------------------------------------------------ lainnya
    public function detail(int $id)
    {
        return view('tilang/detail', ['title' => 'Detail Tilang', 'heading' => 'Detail Surat Tilang', 'item' => $this->cari($id)]);
    }

    public function cetak(int $id)
    {
        return view('tilang/cetak', ['item' => $this->cari($id)]);
    }

    /** Ubah status cepat: Lunas / Menunggu Bayar / Diblokir */
    public function status(int $id)
    {
        $item   = $this->cari($id);
        $status = (string) $this->request->getPost('status');
        if (! in_array($status, $this->cfg->statusList, true)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }
        $this->m->update($id, ['status' => $status]);

        return redirect()->back()->with('success', "Status {$item['no_register']} diubah menjadi {$status}.");
    }

    public function hapus(int $id)
    {
        $item = $this->cari($id);
        $this->hapusFile($item['bukti_foto']);
        $this->m->delete($id);

        return redirect()->to('tilang')->with('success', "Data {$item['no_register']} dihapus.");
    }

    /** Menyajikan foto bukti unggahan (hanya untuk yang sudah login) */
    public function bukti(string $nama)
    {
        $path = self::DIR_BUKTI . $nama;
        if (! preg_match('/^[a-f0-9]{16,40}\.(jpg|png|webp)$/', $nama) || ! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }
        $mime = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][pathinfo($nama, PATHINFO_EXTENSION)];

        return $this->response->setContentType($mime)->setHeader('Cache-Control', 'private, max-age=86400')->setBody(file_get_contents($path));
    }
}
