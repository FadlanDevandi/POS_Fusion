<?php

namespace App\Controllers;

use App\Models\PemasokModel;

class Pemasok extends BaseController
{
    protected PemasokModel $model;

    public function __construct()
    {
        $this->model = new PemasokModel();
    }

    public function index()
    {
        return view('pemasok/index', [
            'title'   => 'Data Pemasok — POS Fusion',
            'pemasok' => $this->model->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'nama'    => 'required|min_length[2]|max_length[100]',
            'telepon' => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert([
            'nama'    => trim((string) $this->request->getPost('nama')),
            'telepon' => trim((string) $this->request->getPost('telepon')),
            'alamat'  => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/pemasok')->with('success', 'Data pemasok berhasil ditambahkan.');
    }

    public function update($id)
    {
        $rules = [
            'nama'    => 'required|min_length[2]|max_length[100]',
            'telepon' => 'permit_empty|max_length[20]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, [
            'nama'    => trim((string) $this->request->getPost('nama')),
            'telepon' => trim((string) $this->request->getPost('telepon')),
            'alamat'  => trim((string) $this->request->getPost('alamat')),
        ]);

        return redirect()->to('/pemasok')->with('success', 'Data pemasok berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $this->model->delete($id);
            return redirect()->to('/pemasok')->with('success', 'Data pemasok berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/pemasok')->with('error', 'Pemasok tidak dapat dihapus karena masih memiliki riwayat transaksi pembelian.');
        }
    }
}