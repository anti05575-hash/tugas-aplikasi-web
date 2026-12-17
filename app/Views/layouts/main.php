<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'E-TILANG') ?> · E-TILANG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="<?= site_url('dashboard') ?>">
            <span class="brand-mark"><i class="bi bi-shield-check"></i></span>
            <span>E-TILANG<small>Panel <?= is_admin() ? 'Admin' : 'Petugas' ?></small></span>
        </a>
        <div class="admin-mini">
            <div class="avatar"><i class="bi bi-person-fill"></i></div>
            <div><b><?= esc(admin('nama')) ?></b><small><?= is_admin() ? 'Administrator' : 'Petugas' ?></small></div>
        </div>
        <div class="nav-label">MENU UTAMA</div>
        <nav class="side-nav">
            <a href="<?= site_url('dashboard') ?>" class="<?= url_is('dashboard') ? 'active' : '' ?>"><i class="bi bi-grid-1x2"></i>Dashboard</a>
            <a href="<?= site_url('tilang') ?>" class="<?= url_is('tilang*') ? 'active' : '' ?>"><i class="bi bi-card-list"></i>Data Tilang</a>
            <a href="<?= site_url('kamera') ?>" class="<?= url_is('kamera*') ? 'active' : '' ?>"><i class="bi bi-camera-video"></i>Kamera ETLE</a>
            <a href="<?= site_url('laporan') ?>" class="<?= url_is('laporan*') ? 'active' : '' ?>"><i class="bi bi-bar-chart"></i>Laporan &amp; Statistik</a>
            <?php if (is_admin()) : ?>
                <a href="<?= site_url('pengguna') ?>" class="<?= url_is('pengguna*') ? 'active' : '' ?>"><i class="bi bi-people"></i>Pengguna &amp; Hak Akses</a>
            <?php endif ?>
        </nav>
        <div class="sidebar-bottom">
            <a href="<?= site_url('cek-tilang') ?>" target="_blank"><i class="bi bi-phone"></i>Portal Masyarakat</a>
            <a href="<?= site_url('profil') ?>" class="<?= url_is('profil*') ? 'active' : '' ?>"><i class="bi bi-person-gear"></i>Profil Saya</a>
            <form method="post" action="<?= site_url('logout') ?>"><?= csrf_field() ?><button class="logout-btn"><i class="bi bi-box-arrow-right"></i>Keluar</button></form>
        </div>
    </aside>

    <main class="main-area">
        <header class="topbar">
            <div><span class="eyebrow">SISTEM MANAJEMEN TILANG ELEKTRONIK</span><h5 class="mb-0"><?= esc($heading ?? 'Dashboard') ?></h5></div>
            <div class="top-actions">
                <span class="date-chip"><i class="bi bi-calendar3"></i> <?= date('d M Y') ?></span>
                <a class="top-user" href="<?= site_url('profil') ?>"><span class="avatar avatar-sm"><i class="bi bi-person"></i></span><span><?= esc(admin('nama')) ?></span></a>
            </div>
        </header>

        <section class="page-content">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= esc(session()->getFlashdata('success')) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-2"></i><?= esc(session()->getFlashdata('error')) ?><button class="btn-close" data-bs-dismiss="alert"></button></div>
            <?php endif ?>
            <?php $errs = (array) session()->getFlashdata('errors'); if ($errs) : ?>
                <div class="alert alert-danger"><b>Periksa kembali isian Anda:</b><ul class="mb-0 mt-1"><?php foreach ($errs as $e) : ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div>
            <?php endif ?>
            <?= $this->renderSection('content') ?>
        </section>

        <footer class="footer">© <?= date('Y') ?> E-TILANG · Sistem Manajemen Tilang Elektronik <span>Prototype akademik</span></footer>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
