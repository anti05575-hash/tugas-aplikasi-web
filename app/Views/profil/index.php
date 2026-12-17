<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="welcome-row"><div><h3>Profil Saya</h3><p>Perbarui nama dan password akun Anda.</p></div></div>
<div class="row"><div class="col-lg-6">
    <form method="post" action="<?= site_url('profil') ?>" class="panel">
        <?= csrf_field() ?>
        <label class="form-label">Email (tidak dapat diubah)</label><input class="form-control" value="<?= esc($u['email']) ?>" disabled>
        <label class="form-label mt-3">Peran</label><input class="form-control" value="<?= $u['role'] === 'admin' ? 'Admin' : 'Petugas' ?>" disabled>
        <label class="form-label mt-3">Nama</label><input name="nama" class="form-control<?= fcls('nama') ?>" value="<?= esc(old('nama', $u['nama'])) ?>" required><?= ferr('nama') ?>
        <hr class="my-4"><h6>Ganti Password <span class="text-muted fw-normal">(opsional)</span></h6>
        <label class="form-label mt-2">Password saat ini</label><input type="password" name="password_lama" class="form-control<?= fcls('password_lama') ?>" autocomplete="current-password"><?= ferr('password_lama') ?>
        <label class="form-label mt-3">Password baru</label><input type="password" name="password" minlength="8" class="form-control<?= fcls('password') ?>" autocomplete="new-password"><?= ferr('password') ?>
        <label class="form-label mt-3">Ulangi password baru</label><input type="password" name="konfirmasi" class="form-control<?= fcls('konfirmasi') ?>" autocomplete="new-password"><?= ferr('konfirmasi') ?>
        <button class="btn btn-primary w-100 mt-4">Simpan Profil</button>
    </form>
</div></div>
<?= $this->endSection() ?>
