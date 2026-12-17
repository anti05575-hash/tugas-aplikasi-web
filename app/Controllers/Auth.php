<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('admin_id')) {
            return redirect()->to('dashboard');
        }
        if (strtoupper($this->request->getMethod()) !== 'POST') {
            return view('auth/login');
        }

        // batasi percobaan login: 10 kali per menit per alamat IP
        if (! service('throttler')->check('login_' . md5($this->request->getIPAddress()), 10, MINUTE)) {
            return view('auth/login', ['error' => 'Terlalu banyak percobaan. Coba lagi sebentar lagi.']);
        }

        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $admin    = $email !== '' ? (new AdminModel())->where('email', $email)->first() : null;

        // pesan sama untuk email salah maupun password salah
        if (! $admin || ! password_verify($password, $admin['password'])) {
            return view('auth/login', ['error' => 'Email atau password tidak sesuai.', 'email' => $email]);
        }

        session()->regenerate(true); // cegah session fixation
        session()->set([
            'admin_id' => $admin['id'],
            'admin'    => ['id' => $admin['id'], 'nama' => $admin['nama'], 'email' => $admin['email'], 'role' => $admin['role']],
        ]);

        return redirect()->to('dashboard')->with('success', 'Selamat datang, ' . $admin['nama'] . '.');
    }

    public function logout()
    {
        session()->remove(['admin_id', 'admin']);
        session()->regenerate(true);

        return redirect()->to('login')->with('success', 'Anda berhasil keluar.');
    }
}
