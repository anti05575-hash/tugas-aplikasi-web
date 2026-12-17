<?php

namespace App\Models;

use CodeIgniter\Model;

class KameraModel extends Model
{
    protected $table         = 'kamera';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode', 'nama', 'lokasi', 'koordinat', 'status', 'keterangan'];

    /** Kode berikutnya, contoh ETLE-005 */
    public function kodeBaru(): string
    {
        $row = $this->db->query("SELECT MAX(CAST(SUBSTRING(kode, 6) AS UNSIGNED)) AS n FROM kamera WHERE kode LIKE 'ETLE-%'")->getRow();

        return 'ETLE-' . str_pad((string) (((int) ($row->n ?? 0)) + 1), 3, '0', STR_PAD_LEFT);
    }

    /** Jumlah tilang yang memakai kamera ini */
    public function jumlahTilang(string $kode): int
    {
        return (int) $this->db->table('tilang')->where('id_kamera', $kode)->countAllResults();
    }
}
