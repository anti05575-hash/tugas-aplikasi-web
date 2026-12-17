<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="welcome-row">
    <div><h3>Pemantauan Kamera ETLE</h3><p>Status perangkat kamera dan statistik tangkapan dari database.</p></div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <span class="soft-badge"><i class="bi bi-broadcast me-1"></i> Simulasi pemantauan</span>
        <?php if (is_admin()) : ?><a href="<?= site_url('kamera/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Tambah Kamera</a><?php endif ?>
    </div>
</div>
<div class="alert alert-info"><i class="bi bi-info-circle me-2"></i>Halaman ini adalah prototipe. Streaming CCTV dan deteksi AI memerlukan perangkat kamera serta integrasi layanan ETLE resmi. Tombol <b>Simulasi tangkapan</b> membuat satu data tilang contoh seolah-olah ditangkap kamera.</div>

<?php if (! $cameras) : ?>
    <div class="panel text-center py-5"><i class="bi bi-camera-video-off fs-1 text-muted"></i><p class="mt-2 mb-0 text-muted">Belum ada kamera terdaftar.<?= is_admin() ? ' Klik <b>Tambah Kamera</b> untuk memulai.' : '' ?></p></div>
<?php endif ?>

<div class="row g-3">
    <?php foreach ($cameras as $c) : $s = $stats[$c['kode']] ?? ['total' => 0, 'hari_ini' => 0, 'terakhir' => null]; $on = $c['status'] === 'Online'; ?>
        <div class="col-md-6"><div class="camera-card">
            <div class="camera-preview"><i class="bi bi-camera-video"></i><span>PREVIEW KAMERA</span><b class="live-tag <?= $on ? '' : 'offline' ?>"><?= strtoupper($c['status']) ?></b></div>
            <div class="camera-info">
                <div><h6><?= esc($c['nama']) ?></h6><small><?= esc($c['kode']) ?> · <?= esc($c['lokasi']) ?></small>
                    <?php if ($c['koordinat']) : ?><small class="d-block"><i class="bi bi-geo-alt"></i> <?= esc($c['koordinat']) ?> · <a class="text-link" target="_blank" rel="noopener" href="https://www.google.com/maps?q=<?= esc(str_replace(' ', '', $c['koordinat']), 'url') ?>">peta</a></small><?php endif ?>
                    <?php if ($c['keterangan']) : ?><small class="d-block fst-italic"><?= esc($c['keterangan']) ?></small><?php endif ?></div>
                <span class="status <?= $on ? 'paid' : 'blocked' ?>"><?= $c['status'] ?></span>
            </div>
            <div class="camera-stat">
                <div><b><?= (int) $s['hari_ini'] ?></b>Hari ini</div>
                <div><b><?= (int) $s['total'] ?></b>Total tangkapan</div>
                <div><b><?= $s['terakhir'] ? tgl_waktu($s['terakhir']) : '-' ?></b>Terakhir</div>
            </div>
            <div class="px-3 pb-3 d-flex gap-2 flex-wrap">
                <form method="post" action="<?= site_url('kamera/simulasi/' . $c['kode']) ?>" class="flex-grow-1"><?= csrf_field() ?>
                    <button class="btn btn-outline-primary w-100" <?= $on ? '' : 'disabled' ?>><i class="bi bi-lightning-charge me-1"></i>Simulasi tangkapan</button></form>
                <?php if (is_admin()) : ?>
                    <form method="post" action="<?= site_url('kamera/status/' . $c['id']) ?>"><?= csrf_field() ?>
                        <button class="btn btn-light" title="<?= $on ? 'Jadikan Offline' : 'Jadikan Online' ?>" data-confirm="<?= $on ? 'Jadikan kamera ' . esc($c['kode'], 'attr') . ' Offline?' : 'Jadikan kamera ' . esc($c['kode'], 'attr') . ' Online?' ?>"><i class="bi bi-power"></i></button></form>
                    <a href="<?= site_url('kamera/edit/' . $c['id']) ?>" class="btn btn-light" title="Ubah"><i class="bi bi-pencil"></i></a>
                    <form method="post" action="<?= site_url('kamera/hapus/' . $c['id']) ?>"><?= csrf_field() ?>
                        <button class="btn btn-light text-danger" title="Hapus" data-confirm="Hapus kamera <?= esc($c['kode'], 'attr') ?>? Kamera yang sudah dipakai data tilang tidak bisa dihapus."><i class="bi bi-trash"></i></button></form>
                <?php endif ?>
            </div>
        </div></div>
    <?php endforeach ?>
</div>
<?= $this->endSection() ?>
