<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="welcome-row">
    <div><h3>Detail Surat Tilang</h3><p>Informasi bukti visual dan pembayaran ETLE.</p></div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= site_url('tilang/cetak/' . $item['id']) ?>" target="_blank" class="btn btn-light"><i class="bi bi-printer me-1"></i>Cetak</a>
        <a href="<?= site_url('tilang') ?>" class="btn btn-light">Kembali</a>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7"><div class="panel">
        <h6>Bukti Visual ETLE</h6>
        <?php if ($img = bukti_url($item['bukti_foto'])) : ?>
            <img src="<?= esc($img) ?>" class="evidence-img" alt="Bukti ETLE">
        <?php else : ?>
            <div class="evidence-placeholder"><i class="bi bi-camera-video"></i><span>Foto bukti belum diunggah</span></div>
        <?php endif ?>
        <p class="mt-3 mb-1"><b>ID Kamera:</b> <?= esc($item['id_kamera'] ?: '-') ?></p>
        <p class="mb-1"><b>Koordinat:</b> <?= esc($item['koordinat'] ?: '-') ?>
            <?php if ($item['koordinat']) : ?> · <a class="text-link" target="_blank" rel="noopener" href="https://www.google.com/maps?q=<?= esc(str_replace(' ', '', $item['koordinat']), 'url') ?>">Lihat peta</a><?php endif ?></p>
        <p class="mb-0"><b>Waktu:</b> <?= tgl_waktu($item['tanggal_waktu']) ?></p>
    </div></div>
    <div class="col-lg-5"><div class="panel">
        <?= status_badge($item['status']) ?>
        <h6 class="mt-3">Rincian Surat Tilang &amp; Pembayaran</h6>
        <dl class="detail-list">
            <?php foreach (['no_register' => 'No. Register', 'no_polisi' => 'No. Polisi', 'jenis_kendaraan' => 'Jenis Kendaraan', 'jenis_pelanggaran' => 'Pelanggaran', 'pasal' => 'Pasal', 'lokasi' => 'Lokasi', 'kode_bayar' => 'Kode Bayar'] as $k => $v) : ?>
                <div><dt><?= $v ?></dt><dd><?= esc($item[$k] ?: '-') ?></dd></div>
            <?php endforeach ?>
            <div><dt>Besaran Denda</dt><dd class="fw-bold text-primary"><?= rupiah($item['denda']) ?></dd></div>
        </dl>

        <div class="status-actions mb-3">
            <small class="text-muted d-block mb-2">Ubah status cepat:</small>
            <?php foreach ([['Lunas', 'success', 'bi-check-circle'], ['Menunggu Bayar', 'warning', 'bi-clock-history'], ['Diblokir', 'danger', 'bi-shield-lock']] as [$s, $warna, $ikon]) :
                if ($s === $item['status']) { continue; } ?>
                <form method="post" action="<?= site_url('tilang/status/' . $item['id']) ?>"><?= csrf_field() ?><input type="hidden" name="status" value="<?= $s ?>">
                    <button class="btn btn-sm btn-outline-<?= $warna ?>" data-confirm="Ubah status menjadi <?= $s ?>?"><i class="bi <?= $ikon ?> me-1"></i><?= $s ?></button></form>
            <?php endforeach ?>
        </div>

        <a href="<?= site_url('tilang/edit/' . $item['id']) ?>" class="btn btn-primary w-100"><i class="bi bi-pencil me-1"></i>Edit Data Tilang</a>
        <?php if (is_admin()) : ?>
            <form method="post" action="<?= site_url('tilang/hapus/' . $item['id']) ?>" class="mt-2"><?= csrf_field() ?>
                <button class="btn btn-outline-danger w-100" data-confirm="Hapus data <?= esc($item['no_register'], 'attr') ?>? Tindakan ini tidak bisa dibatalkan."><i class="bi bi-trash me-1"></i>Hapus Data</button></form>
        <?php endif ?>
    </div></div>
</div>
<?= $this->endSection() ?>
