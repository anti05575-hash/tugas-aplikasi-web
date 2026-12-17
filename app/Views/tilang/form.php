<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$edit = $item !== null;
$val  = static fn (string $k, $default = '') => old($k, $item[$k] ?? $default);
$tw   = old('tanggal_waktu', $edit ? date('Y-m-d\TH:i', strtotime($item['tanggal_waktu'])) : date('Y-m-d\TH:i'));
?>
<div class="welcome-row">
    <div><h3><?= $edit ? 'Edit Data Tilang' : 'Tambah Data Tilang' ?></h3><p>Lengkapi informasi pelanggaran di bawah ini.</p></div>
    <a href="<?= site_url('tilang') ?>" class="btn btn-light">Kembali</a>
</div>
<form class="panel" method="post" enctype="multipart/form-data" action="<?= site_url($edit ? 'tilang/update/' . $item['id'] : 'tilang/simpan') ?>">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nomor Register</label>
            <input class="form-control<?= fcls('no_register') ?>" name="no_register" value="<?= esc($val('no_register', $noBaru)) ?>" required><?= ferr('no_register') ?></div>
        <div class="col-md-6"><label class="form-label">Nomor Polisi</label>
            <input class="form-control text-uppercase<?= fcls('no_polisi') ?>" name="no_polisi" value="<?= esc($val('no_polisi')) ?>" placeholder="PA 1234 AB" required><?= ferr('no_polisi') ?></div>

        <div class="col-md-6"><label class="form-label">Jenis Kendaraan</label>
            <select class="form-select<?= fcls('jenis_kendaraan') ?>" name="jenis_kendaraan" id="fKendaraan"><?php foreach ($cfg->jenisKendaraan as $j) : ?><option <?= $val('jenis_kendaraan') === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach ?></select><?= ferr('jenis_kendaraan') ?></div>
        <div class="col-md-6"><label class="form-label">Jenis Pelanggaran</label>
            <select class="form-select<?= fcls('jenis_pelanggaran') ?>" name="jenis_pelanggaran" id="fPelanggaran"><?php foreach (array_keys($cfg->pelanggaran) as $j) : ?><option <?= $val('jenis_pelanggaran') === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach ?></select><?= ferr('jenis_pelanggaran') ?></div>

        <div class="col-md-6"><label class="form-label">Pasal Pelanggaran</label>
            <input class="form-control<?= fcls('pasal') ?>" name="pasal" id="fPasal" value="<?= esc($val('pasal')) ?>" required><?= ferr('pasal') ?>
            <div class="hint">Terisi otomatis dari jenis pelanggaran, boleh diubah.</div></div>
        <div class="col-md-6"><label class="form-label">Besaran Denda (Rp)</label>
            <input class="form-control<?= fcls('denda') ?>" type="number" min="0" step="1000" name="denda" id="fDenda" value="<?= esc($val('denda')) ?>" required><?= ferr('denda') ?></div>

        <div class="col-md-6"><label class="form-label">Tanggal &amp; Waktu</label>
            <input class="form-control<?= fcls('tanggal_waktu') ?>" type="datetime-local" name="tanggal_waktu" value="<?= esc($tw) ?>" required><?= ferr('tanggal_waktu') ?></div>
        <div class="col-md-6"><label class="form-label">ID Kamera</label>
            <select class="form-select<?= fcls('id_kamera') ?>" name="id_kamera" id="fKamera"><option value="">— Tanpa kamera (input manual) —</option>
                <?php foreach ($kamera as $k) : ?><option value="<?= esc($k['kode'], 'attr') ?>" <?= $val('id_kamera') === $k['kode'] ? 'selected' : '' ?>><?= esc($k['kode']) ?> · <?= esc($k['nama']) ?><?= $k['status'] === 'Offline' ? ' (offline)' : '' ?></option><?php endforeach ?></select><?= ferr('id_kamera') ?></div>

        <div class="col-md-6"><label class="form-label">Lokasi</label>
            <input class="form-control<?= fcls('lokasi') ?>" name="lokasi" id="fLokasi" value="<?= esc($val('lokasi')) ?>" required><?= ferr('lokasi') ?></div>
        <div class="col-md-6"><label class="form-label">Koordinat</label>
            <input class="form-control<?= fcls('koordinat') ?>" name="koordinat" id="fKoordinat" value="<?= esc($val('koordinat')) ?>" placeholder="-2.5330,140.7180"><?= ferr('koordinat') ?></div>

        <div class="col-md-6"><label class="form-label">Status Pembayaran</label>
            <select class="form-select<?= fcls('status') ?>" name="status"><?php foreach ($cfg->statusList as $s) : ?><option <?= $val('status', 'Menunggu Bayar') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select><?= ferr('status') ?></div>
        <div class="col-md-6"><label class="form-label">Kode Pembayaran / VA</label>
            <input class="form-control<?= fcls('kode_bayar') ?>" name="kode_bayar" value="<?= esc($val('kode_bayar')) ?>" placeholder="Kosongkan agar dibuat otomatis (contoh: <?= $kodeBaru ?>)"><?= ferr('kode_bayar') ?></div>

        <div class="col-12"><hr class="my-1"><label class="form-label mt-3">Bukti Foto</label></div>
        <?php if ($edit && bukti_url($item['bukti_foto'])) : ?>
            <div class="col-12"><img src="<?= esc(bukti_url($item['bukti_foto'])) ?>" alt="Bukti saat ini" style="max-height:140px;border-radius:8px">
                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="hapus_bukti" value="1" id="hb"><label class="form-check-label small" for="hb">Hapus foto bukti saat ini</label></div></div>
        <?php endif ?>
        <div class="col-md-6"><label class="form-label">Unggah foto (JPG/PNG/WEBP, maks. <?= $cfg->maksFotoKB / 1024 ?> MB)</label>
            <input class="form-control<?= fcls('bukti') ?>" type="file" name="bukti" accept="image/jpeg,image/png,image/webp"><?= ferr('bukti') ?></div>
        <div class="col-md-6"><label class="form-label">atau URL foto (https, opsional)</label>
            <input class="form-control<?= fcls('bukti_url') ?>" name="bukti_url" value="<?= esc(old('bukti_url', ($edit && str_starts_with((string) $item['bukti_foto'], 'https://')) ? $item['bukti_foto'] : '')) ?>" placeholder="https://..."><?= ferr('bukti_url') ?></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>Simpan Data</button><a href="<?= site_url('tilang') ?>" class="btn btn-light">Batal</a></div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const PELANGGARAN = <?= json_encode($cfg->pelanggaran) ?>, KAMERA = <?= json_encode(array_column($kamera, null, 'kode')) ?>;
const $ = id => document.getElementById(id);
// pilih jenis pelanggaran -> isi pasal & denda bawaan
$('fPelanggaran').addEventListener('change', e => { const p = PELANGGARAN[e.target.value]; if (p) { $('fPasal').value = p.pasal; $('fDenda').value = p.denda; } });
// pilih kamera -> isi lokasi & koordinat
$('fKamera').addEventListener('change', e => { const k = KAMERA[e.target.value]; if (k) { $('fLokasi').value = k.lokasi; $('fKoordinat').value = k.koordinat || ''; } });
<?php if (! $edit && old('pasal') === null) : ?>$('fPelanggaran').dispatchEvent(new Event('change'));<?php endif ?>
</script>
<?= $this->endSection() ?>
