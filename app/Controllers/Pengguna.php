<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Pengguna extends BaseController
{
    protected PenggunaModel $model;

    public function __construct()
    {
        $this->model = new PenggunaModel();
    }

    public function index()
    {
        return view('pengguna/index', [
            'title'    => 'Manajemen Pengguna — POS Fusion',
            'pengguna' => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_lengkap'  => 'required|min_length[3]|max_length[100]',
            'nama_pengguna' => 'required|alpha_dash|min_length[3]|max_length[50]|is_unique[pengguna.nama_pengguna]',
            'kata_sandi'    => 'required|min_length[6]',
            'peran'         => 'required|in_list[admin,kasir,staf_gudang,owner]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'nama_lengkap'  => trim((string) $this->request->getPost('nama_lengkap')),
            'nama_pengguna' => trim((string) $this->request->getPost('nama_pengguna')),
            'kata_sandi'    => password_hash((string) $this->request->getPost('kata_sandi'), PASSWORD_DEFAULT),
            'peran'         => $this->request->getPost('peran'),
            'aktif'         => $this->request->getPost('aktif') ? 1 : 0,
            'dibuat_pada'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/pengguna')->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update($id)
    {
        $rules = [
            'nama_lengkap'  => 'required|min_length[3]|max_length[100]',
            'nama_pengguna' => "required|alpha_dash|min_length[3]|max_length[50]|is_unique[pengguna.nama_pengguna,id,{$id}]",
            'peran'         => 'required|in_list[admin,kasir,staf_gudang,owner]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_lengkap'  => trim((string) $this->request->getPost('nama_lengkap')),
            'nama_pengguna' => trim((string) $this->request->getPost('nama_pengguna')),
            'peran'         => $this->request->getPost('peran'),
            'aktif'         => $this->request->getPost('aktif') ? 1 : 0,
        ];

        $passwordBaru = (string) $this->request->getPost('kata_sandi');
        if ($passwordBaru !== '') {
            $data['kata_sandi'] = password_hash($passwordBaru, PASSWORD_DEFAULT);
        }

        $this->model->update($id, $data);

        return redirect()->to('/pengguna')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((int) $id === (int) session()->get('pengguna_id')) {
            return redirect()->to('/pengguna')->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan login.');
        }

        try {
            $this->model->delete($id);
            return redirect()->to('/pengguna')->with('success', 'Akun pengguna berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/pengguna')->with('error', 'Pengguna memiliki riwayat aktivitas; nonaktifkan status akun alih-alih menghapusnya.');
        }
    }
}