<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="welcome-row">
    <div><h3>Selamat datang, <?= esc(admin('nama')) ?>! 👋</h3><p>Berikut ringkasan aktivitas penindakan tilang elektronik.</p></div>
    <a class="btn btn-primary" href="<?= site_url('tilang/tambah') ?>"><i class="bi bi-plus-lg me-2"></i>Tambah Tilang</a>
</div>

<div class="row g-3 mb-3">
    <?php foreach ([
        ['blue', 'bi-car-front', 'Total Pelanggaran', number_format($stats['total']), 'Seluruh data tercatat'],
        ['orange', 'bi-clock-history', 'Menunggu Pembayaran', number_format($stats['menunggu']), 'Perlu ditindaklanjuti'],
        ['green', 'bi-check-circle', 'Sudah Lunas', number_format($stats['lunas']), 'Pembayaran terverifikasi'],
        ['red', 'bi-shield-lock', 'Blokir STNK Aktif', number_format($stats['diblokir']), 'Status diblokir'],
    ] as [$warna, $ikon, $label, $nilai, $ket]) : ?>
        <div class="col-md-6 col-xl-3"><div class="stat-card"><div class="stat-icon <?= $warna ?>"><i class="bi <?= $ikon ?>"></i></div>
            <div><span><?= $label ?></span><strong><?= $nilai ?></strong><small><?= $ket ?></small></div></div></div>
    <?php endforeach ?>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="stat-card"><div class="stat-icon green"><i class="bi bi-cash-coin"></i></div><div><span>Denda Terkumpul</span><strong><?= rupiah($stats['terkumpul']) ?></strong><small>Dari tilang berstatus Lunas</small></div></div></div>
    <div class="col-md-6"><div class="stat-card"><div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div><div><span>Tunggakan Denda</span><strong><?= rupiah($stats['tunggakan']) ?></strong><small>Menunggu bayar + diblokir</small></div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7"><div class="panel h-100">
        <div class="panel-head"><div><h6>Tren Pelanggaran Harian</h6><p>Jumlah tilang per hari, 7 hari terakhir</p></div><span class="soft-badge">Minggu ini</span></div>
        <div class="chart-wrap"><canvas id="trendChart"></canvas></div>
    </div></div>
    <div class="col-lg-5"><div class="panel h-100">
        <div class="panel-head"><div><h6>Jenis Pelanggaran Dominan</h6><p>Berdasarkan seluruh data</p></div></div>
        <div class="chart-wrap"><canvas id="typeChart"></canvas></div>
    </div></div>
</div>

<div class="panel">
    <div class="panel-head"><div><h6>Daftar Tilang Terbaru</h6><p>Data penindakan yang terakhir terjadi</p></div><a href="<?= site_url('tilang') ?>" class="text-link">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>No. Register</th><th>No. Polisi</th><th>Jenis Pelanggaran</th><th>Tanggal &amp; Waktu</th><th>Lokasi</th><th>Denda</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $r) : ?>
            <tr>
                <td class="fw-semibold"><a class="text-decoration-none" href="<?= site_url('tilang/detail/' . $r['id']) ?>"><?= esc($r['no_register']) ?></a></td>
                <td><?= esc($r['no_polisi']) ?></td><td><?= esc($r['jenis_pelanggaran']) ?></td><td><?= tgl_waktu($r['tanggal_waktu']) ?></td>
                <td><?= esc($r['lokasi']) ?></td><td><?= rupiah($r['denda']) ?></td><td><?= status_badge($r['status']) ?></td>
            </tr>
        <?php endforeach ?>
        <?php if (! $recent) : ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada data tilang.</td></tr><?php endif ?>
        </tbody>
    </table></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('trendChart'), {
    type: 'bar',
    data: {labels: <?= json_encode($trend['labels']) ?>, datasets: [{label: 'Pelanggaran', data: <?= json_encode($trend['data']) ?>, backgroundColor: '#2674dc', borderRadius: 7}]},
    options: {maintainAspectRatio: false, plugins: {legend: {display: false}}, scales: {y: {beginAtZero: true, ticks: {precision: 0}, grid: {color: '#edf1f6'}}, x: {grid: {display: false}}}}
});
new Chart(document.getElementById('typeChart'), {
    type: 'doughnut',
    data: {labels: <?= json_encode(array_column($jenis, 'nama')) ?>, datasets: [{data: <?= json_encode(array_map('intval', array_column($jenis, 'jumlah'))) ?>, backgroundColor: ['#2474df', '#f5a623', '#20ad79', '#8b9bb2', '#e45b5b', '#7c5cd6'], borderWidth: 0}]},
    options: {maintainAspectRatio: false, cutout: '64%', plugins: {legend: {position: 'bottom', labels: {usePointStyle: true, padding: 14, boxWidth: 8}}}}
});
</script>
<?= $this->endSection() ?>
