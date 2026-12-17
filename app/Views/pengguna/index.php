<?= $this->extend('layouts/main') ?><?= $this->section('content') ?><div class="welcome-row">
    <div>
        <h3>Pengguna & Hak Akses</h3>
        <p>Kelola akun administrator aplikasi.</p>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel">
            <h6>Daftar Administrator</h6>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody><?php foreach ($users as $u): ?><tr>
                                <td><?= esc($u['nama']) ?></td>
                                <td><?= esc($u['email']) ?></td>
                                <td><span class="soft-badge"><?= esc($u['role']) ?></span></td>
                            </tr><?php endforeach ?></tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <form method="post" action="<?= site_url('pengguna/simpan') ?>" class="panel"><?= csrf_field() ?><h6>Tambah Administrator</h6><label class="form-label mt-3">Nama</label><input name="nama" class="form-control" required><label class="form-label mt-3">Email</label><input type="email" name="email" class="form-control" required><label class="form-label mt-3">Password</label><input type="password" name="password" minlength="8" class="form-control" required><button class="btn btn-primary w-100 mt-3">Simpan Pengguna</button></form>
    </div>
</div><?= $this->endSection() ?>