<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;

class EmployeeController extends BaseController
{
    protected EmployeeModel   $employeeModel;
    protected UserModel       $userModel;
    protected DepartmentModel $departmentModel;
    protected PositionModel   $positionModel;

    public function __construct()
    {
        $this->employeeModel   = new EmployeeModel();
        $this->userModel       = new UserModel();
        $this->departmentModel = new DepartmentModel();
        $this->positionModel   = new PositionModel();
    }

    public function index()
    {
        $search       = $this->request->getGet('search') ?? '';
        $departmentId = (int) ($this->request->getGet('department_id') ?? 0);

        return view('employees/index', [
            'title'       => 'Data Pegawai',
            'employees'   => $this->employeeModel->getAllWithRelations($search, $departmentId),
            'departments' => $this->departmentModel->findAll(),
            'search'      => $search,
            'departmentId'=> $departmentId,
        ]);
    }

    public function show(int $id)
    {
        $employee = $this->employeeModel->getWithRelations($id);
        if (!$employee) {
            return redirect()->to('/employees')->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('employees/show', [
            'title'    => 'Detail Pegawai',
            'employee' => $employee,
        ]);
    }

    public function create()
    {
        return view('employees/create', [
            'title'       => 'Tambah Pegawai',
            'departments' => $this->departmentModel->findAll(),
            'positions'   => $this->positionModel->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'          => 'required|min_length[3]|max_length[100]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'password'      => 'required|min_length[6]',
            'nip'           => 'required|max_length[20]|is_unique[employees.nip]',
            'department_id' => 'required|integer',
            'position_id'   => 'required|integer',
            'gender'        => 'required|in_list[L,P]',
            'salary'        => 'required',
            'photo'         => 'if_exist|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Create user account
        $userId = $this->userModel->insert([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'pegawai',
        ]);

        // Handle photo upload
        $photoName = null;
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $photoName = $photo->getRandomName();
            $photo->move(FCPATH . 'uploads/employees', $photoName);
        }

        // Create employee record
        $this->employeeModel->insert([
            'user_id'       => $userId,
            'department_id' => $this->request->getPost('department_id'),
            'position_id'   => $this->request->getPost('position_id'),
            'nip'           => $this->request->getPost('nip'),
            'gender'        => $this->request->getPost('gender'),
            'phone'         => $this->request->getPost('phone'),
            'address'       => $this->request->getPost('address'),
            'photo'         => $photoName,
            'salary'        => str_replace(['Rp', '.', ',', ' '], '', $this->request->getPost('salary')),
        ]);

        return redirect()->to('/employees')->with('success', 'Pegawai berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $employee = $this->employeeModel->getWithRelations($id);
        if (!$employee) {
            return redirect()->to('/employees')->with('error', 'Data pegawai tidak ditemukan.');
        }

        return view('employees/edit', [
            'title'       => 'Edit Pegawai',
            'employee'    => $employee,
            'departments' => $this->departmentModel->findAll(),
            'positions'   => $this->positionModel->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $employee = $this->employeeModel->find($id);
        if (!$employee) {
            return redirect()->to('/employees')->with('error', 'Data pegawai tidak ditemukan.');
        }

        $rules = [
            'name'          => 'required|min_length[3]|max_length[100]',
            'email'         => "required|valid_email|is_unique[users.email,id,{$employee['user_id']}]",
            'nip'           => "required|max_length[20]|is_unique[employees.nip,id,{$id}]",
            'department_id' => 'required|integer',
            'position_id'   => 'required|integer',
            'gender'        => 'required|in_list[L,P]',
            'salary'        => 'required',
            'photo'         => 'if_exist|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update user
        $userUpdate = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ];
        if ($this->request->getPost('password')) {
            $userUpdate['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $this->userModel->update($employee['user_id'], $userUpdate);

        // Handle photo
        $photoName = $employee['photo'];
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            // Delete old photo
            if ($photoName && file_exists(FCPATH . 'uploads/employees/' . $photoName)) {
                unlink(FCPATH . 'uploads/employees/' . $photoName);
            }
            $photoName = $photo->getRandomName();
            $photo->move(FCPATH . 'uploads/employees', $photoName);
        }

        $this->employeeModel->update($id, [
            'department_id' => $this->request->getPost('department_id'),
            'position_id'   => $this->request->getPost('position_id'),
            'nip'           => $this->request->getPost('nip'),
            'gender'        => $this->request->getPost('gender'),
            'phone'         => $this->request->getPost('phone'),
            'address'       => $this->request->getPost('address'),
            'photo'         => $photoName,
            'salary'        => str_replace(['Rp', '.', ',', ' '], '', $this->request->getPost('salary')),
        ]);

        return redirect()->to('/employees')->with('success', 'Data pegawai berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $employee = $this->employeeModel->getWithRelations($id);
        if (!$employee) {
            return redirect()->to('/employees')->with('error', 'Data pegawai tidak ditemukan.');
        }

        // Delete photo file
        if ($employee['photo'] && file_exists(FCPATH . 'uploads/employees/' . $employee['photo'])) {
            unlink(FCPATH . 'uploads/employees/' . $employee['photo']);
        }

        $this->employeeModel->delete($id);
        $this->userModel->delete($employee['user_id']);

        return redirect()->to('/employees')->with('success', 'Pegawai berhasil dihapus.');
    }
}
