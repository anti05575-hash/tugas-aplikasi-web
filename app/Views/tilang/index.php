<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="welcome-row">
    <div><h3>Data Tilang</h3><p>Kelola seluruh catatan pelanggaran lalu lintas.</p></div>
    <a href="<?= site_url('tilang/tambah') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-2"></i>Tambah Data</a>
</div>
<div class="panel">
    <form class="filter-bar" method="get" action="<?= site_url('tilang') ?>">
        <div class="grow"><label>Cari</label><input name="q" value="<?= esc($f['q']) ?>" class="form-control" placeholder="No. register, no. polisi, lokasi, pelanggaran..."></div>
        <div><label>Status</label><select name="status" class="form-select"><option value="">Semua</option><?php foreach ($statusList as $s) : ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select></div>
        <div><label>Dari</label><input type="date" name="dari" value="<?= esc($f['dari']) ?>" class="form-control"></div>
        <div><label>Sampai</label><input type="date" name="sampai" value="<?= esc($f['sampai']) ?>" class="form-control"></div>
        <div><button class="btn btn-primary"><i class="bi bi-search me-1"></i>Cari</button> <a class="btn btn-light" href="<?= site_url('tilang') ?>">Reset</a></div>
    </form>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>No. Register</th><th>No. Polisi</th><th>Pelanggaran</th><th>Waktu</th><th>Lokasi</th><th>Denda</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($data as $r) : ?>
            <tr>
                <td class="fw-semibold"><?= esc($r['no_register']) ?></td><td><?= esc($r['no_polisi']) ?></td><td><?= esc($r['jenis_pelanggaran']) ?></td>
                <td><?= tgl_waktu($r['tanggal_waktu']) ?></td><td><?= esc($r['lokasi']) ?></td><td><?= rupiah($r['denda']) ?></td><td><?= status_badge($r['status']) ?></td>
                <td class="table-actions">
                    <a class="btn btn-light btn-icon" title="Detail" href="<?= site_url('tilang/detail/' . $r['id']) ?>"><i class="bi bi-eye"></i></a>
                    <a class="btn btn-light btn-icon" title="Edit" href="<?= site_url('tilang/edit/' . $r['id']) ?>"><i class="bi bi-pencil"></i></a>
                    <?php if (is_admin()) : ?>
                        <form method="post" action="<?= site_url('tilang/hapus/' . $r['id']) ?>"><?= csrf_field() ?>
                            <button class="btn btn-light btn-icon text-danger" title="Hapus" data-confirm="Hapus data <?= esc($r['no_register'], 'attr') ?>? Tindakan ini tidak bisa dibatalkan."><i class="bi bi-trash"></i></button>
                        </form>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        <?php if (! $data) : ?><tr><td colspan="8" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif ?>
        </tbody>
    </table></div>
    <div class="panel-foot"><span><?= number_format($total) ?> data ditemukan</span><?= $pager->links('default', 'bootstrap_full') ?></div>
</div>
<?= $this->endSection() ?>
