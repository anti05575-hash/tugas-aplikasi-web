<?php

namespace App\Models;

use CodeIgniter\Model;

class TilangModel extends Model
{
    protected $table         = 'tilang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'no_register', 'no_polisi', 'jenis_kendaraan', 'jenis_pelanggaran', 'pasal', 'tanggal_waktu',
        'lokasi', 'denda', 'status', 'kode_bayar', 'id_kamera', 'koordinat', 'bukti_foto',
    ];

    /** Nomor register berikutnya, contoh: TLG20260005 (TLG + tahun + urutan 4 digit per tahun) */
    public function nomorRegisterBaru(): string
    {
        $prefix = 'TLG' . date('Y');
        $row    = $this->db->query(
            'SELECT MAX(CAST(SUBSTRING(no_register, ?) AS UNSIGNED)) AS n FROM tilang WHERE no_register LIKE ?',
            [strlen($prefix) + 1, $prefix . '%']
        )->getRow();

        return $prefix . str_pad((string) (((int) ($row->n ?? 0)) + 1), 4, '0', STR_PAD_LEFT);
    }

    public static function kodeBayarBaru(): string
    {
        return 'BRIVA' . random_int(100000000000, 999999999999);
    }

    /** Terapkan filter umum (pencarian, status, rentang tanggal, kamera) pada builder/model */
    public function terapkanFilter(array $f): self
    {
        if (($f['q'] ?? '') !== '') {
            $this->groupStart()->like('no_register', $f['q'])->orLike('no_polisi', $f['q'])
                ->orLike('lokasi', $f['q'])->orLike('jenis_pelanggaran', $f['q'])->groupEnd();
        }
        if (($f['status'] ?? '') !== '') {
            $this->where('status', $f['status']);
        }
        if (($f['dari'] ?? '') !== '') {
            $this->where('tanggal_waktu >=', $f['dari'] . ' 00:00:00');
        }
        if (($f['sampai'] ?? '') !== '') {
            $this->where('tanggal_waktu <=', $f['sampai'] . ' 23:59:59');
        }
        if (($f['kamera'] ?? '') !== '') {
            $this->where('id_kamera', $f['kamera']);
        }

        return $this;
    }
}
