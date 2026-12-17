<?php

namespace App\Filters;

use App\Models\AdminModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Wajib login. Data akun diperiksa ulang ke database di setiap permintaan. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id = session()->get('admin_id');
        if (! $id) {
            return redirect()->to('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        $u = (new AdminModel())->find($id);
        if (! $u) { // akun sudah dihapus
            session()->destroy();

            return redirect()->to('login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }
        session()->set('admin', ['id' => $u['id'], 'nama' => $u['nama'], 'email' => $u['email'], 'role' => $u['role']]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
