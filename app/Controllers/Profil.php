<?php

namespace App\Controllers;

use App\Models\AdminModel;

/** Ubah nama dan password akun yang sedang login */
class Profil extends BaseController
{
    public function index()
    {
        return view('profil/index', ['title' => 'Profil Saya', 'heading' => 'Profil Saya', 'u' => (new AdminModel())->find(admin('id'))]);
    }

    public function update()
    {
        $m  = new AdminModel();
        $u  = $m->find(admin('id'));
        $p  = $this->request->getPost();
        $ok = $this->validateData($p, [
            'nama'     => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
            'password' => ['label' => 'Password baru', 'rules' => 'permit_empty|min_length[8]|max_length[72]'],
            'konfirmasi' => ['label' => 'Konfirmasi password', 'rules' => 'matches[password]'],
        ]);
        $err = $ok ? [] : $this->validator->getErrors();

        $data = ['nama' => trim($p['nama'] ?? '')];
        if (($p['password'] ?? '') !== '') {
            if (! password_verify((string) ($p['password_lama'] ?? ''), $u['password'])) {
                $err['password_lama'] = 'Password saat ini tidak sesuai.';
            }
            $data['password'] = password_hash($p['password'], PASSWORD_DEFAULT);
        }
        if ($err) {
            return redirect()->back()->withInput()->with('errors', $err);
        }
        $m->update($u['id'], $data);

        return redirect()->to('profil')->with('success', 'Profil berhasil diperbarui.');
    }
}
