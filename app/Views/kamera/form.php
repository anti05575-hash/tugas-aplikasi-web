<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $edit = $item !== null; $v = static fn (string $k, $d = '') => old($k, $item[$k] ?? $d); ?>
<div class="welcome-row">
    <div><h3><?= $edit ? 'Ubah Kamera ' . esc($item['kode']) : 'Tambah Kamera Baru' ?></h3><p>Kamera yang ditambahkan langsung muncul di panel kamera dan pilihan form tilang.</p></div>
    <a href="<?= site_url('kamera') ?>" class="btn btn-light">Kembali</a>
</div>
<form class="panel" method="post" action="<?= site_url($edit ? 'kamera/update/' . $item['id'] : 'kamera/simpan') ?>" style="max-width:760px">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Kode Kamera</label>
            <input class="form-control text-uppercase<?= fcls('kode') ?>" name="kode" value="<?= esc($v('kode', $kodeBaru)) ?>" <?= $edit ? 'readonly' : 'required' ?>><?= ferr('kode') ?>
            <div class="hint"><?= $edit ? 'Kode tidak dapat diubah karena sudah dipakai di data tilang.' : 'Harus unik. Huruf, angka, tanda - dan _ saja.' ?></div></div>
        <div class="col-md-6"><label class="form-label">Status</label>
            <select class="form-select<?= fcls('status') ?>" name="status"><?php foreach (['Online', 'Offline'] as $s) : ?><option <?= $v('status', 'Online') === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select><?= ferr('status') ?></div>
        <div class="col-md-12"><label class="form-label">Nama Kamera</label>
            <input class="form-control<?= fcls('nama') ?>" name="nama" value="<?= esc($v('nama')) ?>" placeholder="Simpang Abepura" required><?= ferr('nama') ?></div>
        <div class="col-md-12"><label class="form-label">Lokasi</label>
            <input class="form-control<?= fcls('lokasi') ?>" name="lokasi" value="<?= esc($v('lokasi')) ?>" placeholder="Jl. Raya Abepura, Jayapura" required><?= ferr('lokasi') ?></div>
        <div class="col-md-12"><label class="form-label">Koordinat</label>
            <input class="form-control<?= fcls('koordinat') ?>" name="koordinat" value="<?= esc($v('koordinat')) ?>" placeholder="-2.5890,140.6380"><?= ferr('koordinat') ?>
            <div class="hint">Format <b>latitude,longitude</b>. Cara mendapatkannya: klik kanan titik di Google Maps, lalu klik angka koordinatnya untuk menyalin.</div></div>
        <div class="col-md-12"><label class="form-label">Keterangan <span class="text-muted fw-normal">(opsional)</span></label>
            <input class="form-control<?= fcls('keterangan') ?>" name="keterangan" value="<?= esc($v('keterangan')) ?>" placeholder="Arah kamera, jenis perangkat, dll."><?= ferr('keterangan') ?></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i><?= $edit ? 'Simpan Perubahan' : 'Simpan Kamera' ?></button><a href="<?= site_url('kamera') ?>" class="btn btn-light">Batal</a></div>
</form>
<?= $this->endSection() ?>
