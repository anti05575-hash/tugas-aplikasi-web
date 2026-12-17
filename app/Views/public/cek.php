<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cek Tilang ETLE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="public-body">
<nav class="public-nav"><a href="<?= site_url('cek-tilang') ?>"><i class="bi bi-shield-check"></i> E-TILANG</a><span>Portal Masyarakat</span></nav>
<main class="public-wrap">
    <div class="public-title">
        <span class="eyebrow">LAYANAN INFORMASI PUBLIK</span>
        <h1>Cek Status Tilang Anda</h1>
        <p>Masukkan nomor register dan nomor polisi kendaraan untuk melihat informasi tilang.</p>
    </div>
    <form class="panel public-form" method="post" action="<?= site_url('cek-tilang') ?>">
        <?= csrf_field() ?>
        <label class="form-label">Nomor Registrasi Tilang</label>
        <input name="no_register" class="form-control mb-3 text-uppercase" placeholder="Contoh: TLG20260001" value="<?= esc(set_value('no_register')) ?>" required>
        <label class="form-label">Nomor Polisi Kendaraan</label>
        <input name="no_polisi" class="form-control mb-4 text-uppercase" placeholder="Contoh: PA 1234 AB" value="<?= esc(set_value('no_polisi')) ?>" required>
        <button class="btn btn-primary w-100">Cek Status Sekarang <i class="bi bi-search ms-2"></i></button>
    </form>

    <?php if ($info) : ?><div class="alert alert-warning mt-4"><?= esc($info) ?></div><?php endif ?>
    <?php if ($searched) : ?>
        <?php if ($item) : ?>
            <div class="panel mt-4">
                <div class="d-flex justify-content-between align-items-center mb-3"><h5 class="mb-0">Hasil Pencarian</h5><?= status_badge($item['status']) ?></div>
                <dl class="detail-list">
                    <?php foreach (['no_register' => 'No. Register', 'no_polisi' => 'No. Polisi', 'jenis_kendaraan' => 'Jenis Kendaraan', 'jenis_pelanggaran' => 'Pelanggaran', 'pasal' => 'Pasal', 'lokasi' => 'Lokasi'] as $k => $v) : ?>
                        <div><dt><?= $v ?></dt><dd><?= esc($item[$k]) ?></dd></div>
                    <?php endforeach ?>
                    <div><dt>Waktu</dt><dd><?= tgl_waktu($item['tanggal_waktu']) ?></dd></div>
                    <div><dt>Besaran Denda</dt><dd class="fw-bold"><?= rupiah($item['denda']) ?></dd></div>
                </dl>
                <?php if ($item['status'] === 'Menunggu Bayar' && $item['kode_bayar']) : ?>
                    <div class="va-box"><i class="bi bi-credit-card me-1"></i> Kode pembayaran (simulasi):<br><code><?= esc($item['kode_bayar']) ?></code>
                        <div class="hint">Prototipe ini belum terhubung ke bank. Pembayaran sungguhan harus melalui kanal resmi.</div></div>
                <?php elseif ($item['status'] === 'Diblokir') : ?>
                    <div class="alert alert-danger mt-3 mb-0">Status kendaraan diblokir. Silakan selesaikan tilang melalui kanal resmi.</div>
                <?php elseif ($item['status'] === 'Lunas') : ?>
                    <div class="alert alert-success mt-3 mb-0">Tilang ini sudah lunas. Tidak ada tindakan lanjutan.</div>
                <?php endif ?>
            </div>
        <?php else : ?>
            <div class="alert alert-warning mt-4">Data tilang tidak ditemukan. Periksa kembali nomor register dan nomor polisi.</div>
        <?php endif ?>
    <?php endif ?>
    <p class="text-center text-muted small mt-4">Informasi pada portal ini merupakan prototipe akademik. · <a href="<?= site_url('login') ?>">Login petugas</a></p>
</main>
</body>
</html>
