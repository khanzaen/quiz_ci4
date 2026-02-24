<?php

namespace App\Controllers;

use App\Models\PositionModel;

class PositionController extends BaseController
{
    protected PositionModel $model;

    public function __construct()
    {
        $this->model = new PositionModel();
    }

    public function index()
    {
        return view('positions/index', [
            'title'     => 'Manajemen Jabatan',
            'positions' => $this->model->orderBy('position_name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('positions/create', ['title' => 'Tambah Jabatan']);
    }

    public function store()
    {
        $rules = ['position_name' => 'required|min_length[2]|max_length[100]'];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert(['position_name' => $this->request->getPost('position_name')]);

        return redirect()->to('/positions')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $position = $this->model->find($id);
        if (!$position) {
            return redirect()->to('/positions')->with('error', 'Jabatan tidak ditemukan.');
        }

        return view('positions/edit', [
            'title'    => 'Edit Jabatan',
            'position' => $position,
        ]);
    }

    public function update(int $id)
    {
        $position = $this->model->find($id);
        if (!$position) {
            return redirect()->to('/positions')->with('error', 'Jabatan tidak ditemukan.');
        }

        $rules = ['position_name' => 'required|min_length[2]|max_length[100]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, ['position_name' => $this->request->getPost('position_name')]);

        return redirect()->to('/positions')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $position = $this->model->find($id);
        if (!$position) {
            return redirect()->to('/positions')->with('error', 'Jabatan tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/positions')->with('success', 'Jabatan berhasil dihapus.');
    }
}
