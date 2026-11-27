<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();

        return view('mahasiswa/index', [
            'mahasiswa' => $model->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('mahasiswa/create', ['errors' => []]);
    }

    public function store()
    {
        $rules = [
            'nim'      => 'required|max_length[20]',
            'nama'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]',
            'prodi'    => 'required|max_length[100]',
            'angkatan' => 'required|numeric|greater_than_equal_to[2000]|less_than_equal_to[2100]',
            'ipk'      => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[4]',
        ];

        if (! $this->validate($rules)) {
            return view('mahasiswa/create', [
                'errors' => $this->validator->getErrors(),
            ]);
        }

        $model = new MahasiswaModel();
        $model->insert([
            'nim'      => trim((string) $this->request->getPost('nim')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'prodi'    => trim((string) $this->request->getPost('prodi')),
            'angkatan' => (int) $this->request->getPost('angkatan'),
            'ipk'      => (float) $this->request->getPost('ipk'),
        ]);

        return redirect()->to('/mahasiswa');
    }
}