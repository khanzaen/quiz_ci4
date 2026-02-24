<?php

namespace App\Controllers;

use App\Models\DepartmentModel;

class DepartmentController extends BaseController
{
    protected DepartmentModel $model;

    public function __construct()
    {
        $this->model = new DepartmentModel();
    }

    public function index()
    {
        return view('departments/index', [
            'title'       => 'Manajemen Departemen',
            'departments' => $this->model->orderBy('department_name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('departments/create', ['title' => 'Tambah Departemen']);
    }

    public function store()
    {
        $rules = ['department_name' => 'required|min_length[3]|max_length[100]'];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->insert(['department_name' => $this->request->getPost('department_name')]);

        return redirect()->to('/departments')->with('success', 'Departemen berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $department = $this->model->find($id);
        if (!$department) {
            return redirect()->to('/departments')->with('error', 'Departemen tidak ditemukan.');
        }

        return view('departments/edit', [
            'title'      => 'Edit Departemen',
            'department' => $department,
        ]);
    }

    public function update(int $id)
    {
        $department = $this->model->find($id);
        if (!$department) {
            return redirect()->to('/departments')->with('error', 'Departemen tidak ditemukan.');
        }

        $rules = ['department_name' => 'required|min_length[3]|max_length[100]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->model->update($id, ['department_name' => $this->request->getPost('department_name')]);

        return redirect()->to('/departments')->with('success', 'Departemen berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $department = $this->model->find($id);
        if (!$department) {
            return redirect()->to('/departments')->with('error', 'Departemen tidak ditemukan.');
        }

        $this->model->delete($id);

        return redirect()->to('/departments')->with('success', 'Departemen berhasil dihapus.');
    }
}
