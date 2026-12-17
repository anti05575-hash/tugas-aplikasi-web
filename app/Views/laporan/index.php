<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$tabel = static function (string $judul, string $sub, array $rows, string $kolom) : void { $total = array_sum(array_column($rows, 'jumlah')); ?>
    <div class="panel mb-3">
        <div class="panel-head"><div><h6><?= $judul ?></h6><p><?= $sub ?></p></div></div>
        <div class="table-responsive"><table class="table align-middle">
            <thead><tr><th><?= $kolom ?></th><th>Jumlah</th><th style="width:22%">Persentase</th><th>Rata-rata Denda</th><th>Total Denda</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $r) : $pct = $total ? $r['jumlah'] / $total * 100 : 0; ?>
                <tr><td class="fw-semibold"><?= esc($r['nama']) ?></td><td><?= number_format($r['jumlah']) ?></td>
                    <td><div class="d-flex align-items-center gap-2"><div class="bar-mini flex-grow-1"><i style="width:<?= round($pct) ?>%"></i></div><span><?= number_format($pct, 1) ?>%</span></div></td>
                    <td><?= rupiah($r['rata']) ?></td><td><?= rupiah($r['total']) ?></td></tr>
            <?php endforeach ?>
            <?php if (! $rows) : ?><tr><td colspan="5" class="text-center text-muted">Belum ada data untuk direkap.</td></tr><?php endif ?>
            </tbody>
        </table></div>
    </div>
<?php }; ?>
<div class="welcome-row">
    <div><h3>Laporan &amp; Statistik</h3><p>Rekapitulasi pelanggaran. Data dihitung dari database saat halaman dibuka.</p></div>
    <div class="d-flex gap-2 no-print">
        <a class="btn btn-light" href="<?= site_url('laporan/csv?' . http_build_query($f)) ?>"><i class="bi bi-filetype-csv me-2"></i>Ekspor CSV</a>
        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-2"></i>Cetak Laporan</button>
    </div>
</div>

<form class="panel filter-bar no-print" method="get" action="<?= site_url('laporan') ?>">
    <div><label>Dari tanggal</label><input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="form-control"></div>
    <div><label>Sampai tanggal</label><input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="form-control"></div>
    <div><label>Status</label><select name="status" class="form-select"><option value="">Semua</option><?php foreach ($statusList as $s) : ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></div>
    <div><button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Terapkan</button> <a class="btn btn-light" href="<?= site_url('laporan') ?>">Reset</a></div>
</form>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon blue"><i class="bi bi-car-front"></i></div><div><span>Jumlah Pelanggaran</span><strong><?= number_format($sum['jumlah']) ?></strong></div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon blue"><i class="bi bi-cash-stack"></i></div><div><span>Total Denda</span><strong><?= rupiah($sum['total']) ?></strong></div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon green"><i class="bi bi-check-circle"></i></div><div><span>Terkumpul (Lunas)</span><strong><?= rupiah($sum['terkumpul']) ?></strong></div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card"><div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div><div><span>Tunggakan</span><strong><?= rupiah($sum['tunggakan']) ?></strong></div></div></div>
</div>

<?php $tabel('Rekapitulasi Berdasarkan Pasal', 'Jumlah dan nilai denda per pasal', $perPasal, 'Pasal');
$tabel('Berdasarkan Jenis Pelanggaran', 'Pelanggaran yang paling sering terjadi', $perJenis, 'Jenis Pelanggaran');
$tabel('Berdasarkan Status Pembayaran', 'Kondisi penyelesaian tilang', $perStatus, 'Status');
$tabel('Berdasarkan Kamera', 'Sumber tangkapan (Manual = diinput petugas)', $perKamera, 'Kamera'); ?>
<?= $this->endSection() ?>
