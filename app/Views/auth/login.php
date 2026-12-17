<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · E-TILANG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="login-body">
<div class="login-card">
    <div class="login-brand">
        <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
        <div><h3>E-TILANG</h3><p>Sistem Manajemen Tilang Elektronik</p></div>
    </div>
    <div class="login-heading"><span class="eyebrow">SELAMAT DATANG</span><h2>Masuk ke akun Anda</h2><p>Kelola data penindakan lalu lintas dengan mudah.</p></div>

    <?php if (isset($error)) : ?><div class="alert alert-danger"><?= esc($error) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('error')) : ?><div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div><?php endif ?>
    <?php if (session()->getFlashdata('success')) : ?><div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div><?php endif ?>

    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <label class="form-label">Email</label>
        <div class="input-icon"><i class="bi bi-envelope"></i><input type="email" name="email" class="form-control" placeholder="admin@etilang.go.id" value="<?= esc($email ?? '') ?>" required autofocus></div>
        <label class="form-label mt-3">Password</label>
        <div class="input-icon"><i class="bi bi-lock"></i><input type="password" name="password" class="form-control" placeholder="Masukkan password" required></div>
        <button class="btn btn-primary w-100 mt-4 py-3">Masuk Dashboard <i class="bi bi-arrow-right ms-2"></i></button>
    </form>
    <div class="login-hint"><i class="bi bi-info-circle"></i> Akun demo: <b>admin@etilang.go.id</b> atau <b>petugas@etilang.go.id</b> dengan password <b>password</b></div>
    <div class="text-center mt-4"><a href="<?= site_url('cek-tilang') ?>">Cek status tilang masyarakat <i class="bi bi-arrow-up-right"></i></a></div>
</div>
</body>
</html>
