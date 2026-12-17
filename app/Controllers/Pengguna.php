<?php

namespace App\Controllers;

use App\Models\AdminModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Kelola akun admin/petugas (khusus role admin) */
class Pengguna extends BaseController
{
    private AdminModel $m;

    public function __construct()
    {
        $this->m = new AdminModel();
    }

    public function index()
    {
        return view('pengguna/index', ['title' => 'Pengguna & Hak Akses', 'heading' => 'Pengguna & Hak Akses', 'users' => $this->m->orderBy('role')->orderBy('nama')->findAll(), 'edit' => null]);
    }

    public function ubah(int $id)
    {
        $u = $this->m->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('pengguna/index', ['title' => 'Pengguna & Hak Akses', 'heading' => 'Pengguna & Hak Akses', 'users' => $this->m->orderBy('role')->orderBy('nama')->findAll(), 'edit' => $u]);
    }

    private function jumlahAdmin(): int
    {
        return $this->m->where('role', 'admin')->countAllResults();
    }

    private function simpanData(?array $lama)
    {
        $p     = $this->request->getPost();
        $email = strtolower(trim((string) ($p['email'] ?? '')));
        $in    = ['nama' => trim((string) ($p['nama'] ?? '')), 'email' => $email, 'password' => (string) ($p['password'] ?? ''), 'role' => (string) ($p['role'] ?? '')];
        $ok    = $this->validateData($in, [
            'nama'     => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[120]|is_unique[admin.email' . ($lama ? ',id,' . $lama['id'] : '') . ']'],
            'password' => ['label' => 'Password', 'rules' => ($lama ? 'permit_empty' : 'required') . '|min_length[8]|max_length[72]'],
            'role'     => ['label' => 'Peran', 'rules' => 'required|in_list[admin,petugas]'],
        ]);
        $err = $ok ? [] : $this->validator->getErrors();
        if ($lama && $lama['role'] === 'admin' && $in['role'] !== 'admin' && $this->jumlahAdmin() <= 1) {
            $err['role'] = 'Tidak bisa menurunkan peran: ini satu-satunya admin.';
        }
        if ($err) {
            return redirect()->back()->withInput()->with('errors', $err);
        }
        $data = ['nama' => $in['nama'], 'email' => $in['email'], 'role' => $in['role']];
        if ($in['password'] !== '') {
            $data['password'] = password_hash($in['password'], PASSWORD_DEFAULT);
        }
        $lama ? $this->m->update($lama['id'], $data) : $this->m->insert($data);

        return redirect()->to('pengguna')->with('success', 'Pengguna berhasil disimpan.');
    }

    public function simpan()
    {
        return $this->simpanData(null);
    }

    public function update(int $id)
    {
        return $this->simpanData($this->m->find($id) ?? throw PageNotFoundException::forPageNotFound());
    }

    public function hapus(int $id)
    {
        $u = $this->m->find($id) ?? throw PageNotFoundException::forPageNotFound();
        if ($id === (int) admin('id')) {
            return redirect()->to('pengguna')->with('error', 'Akun yang sedang dipakai tidak bisa dihapus.');
        }
        if ($u['role'] === 'admin' && $this->jumlahAdmin() <= 1) {
            return redirect()->to('pengguna')->with('error', 'Tidak bisa menghapus satu-satunya admin.');
        }
        $this->m->delete($id);

        return redirect()->to('pengguna')->with('success', 'Pengguna ' . $u['nama'] . ' dihapus.');
    }
}
