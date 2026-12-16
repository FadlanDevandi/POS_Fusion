<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected PelangganModel $model;

    public function __construct()
    {
        $this->model = new PelangganModel();
    }

    public function index()
    {
        return view('pelanggan/index', [
            'title'     => 'Data Pelanggan — POS Fusion',
            'pelanggan' => $this->model->orderBy('id', 'DESC')->findAll(),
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
            'nama'        => trim((string) $this->request->getPost('nama')),
            'telepon'     => trim((string) $this->request->getPost('telepon')),
            'alamat'      => trim((string) $this->request->getPost('alamat')),
            'dibuat_pada' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil ditambahkan.');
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

        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->model->delete($id);
        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}