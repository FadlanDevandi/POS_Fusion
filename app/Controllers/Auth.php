<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title' => 'Login — POS Fusion',
        ]);
    }

    public function login()
    {
        $rules = [
            'nama_pengguna' => 'required',
            'password'    => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Nama pengguna dan kata sandi wajib diisi.');
        }

        $username = trim((string) $this->request->getPost('nama_pengguna'));
        $password = (string) $this->request->getPost('password');

        $model = new PenggunaModel();
        $user  = $model->where('nama_pengguna', $username)->first();

        if (! $user || ! password_verify($password, $user['kata_sandi'])) {
            return redirect()->back()->withInput()->with('error', 'Nama pengguna atau kata sandi salah.');
        }

        if ((int) $user['aktif'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang nonaktif. Hubungi Admin.');
        }

        session()->regenerate();
        session()->set([
            'isLoggedIn'   => true,
            'pengguna_id'  => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'nama_pengguna'=> $user['nama_pengguna'],
            'peran'        => $user['peran'],
        ]);

        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }
}