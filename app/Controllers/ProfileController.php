<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;

class ProfileController extends BaseController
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
        $userId   = session()->get('user_id');
        $employee = $this->employeeModel->getByUserId($userId);

        return view('profile/index', [
            'title'    => 'Profil Saya',
            'employee' => $employee,
        ]);
    }

    public function edit()
    {
        $userId   = session()->get('user_id');
        $employee = $this->employeeModel->getByUserId($userId);

        if (!$employee) {
            return redirect()->to('/profile')->with('error', 'Data profil tidak ditemukan.');
        }

        return view('profile/edit', [
            'title'       => 'Edit Profil',
            'employee'    => $employee,
            'departments' => $this->departmentModel->findAll(),
            'positions'   => $this->positionModel->findAll(),
        ]);
    }

    public function update()
    {
        $userId   = session()->get('user_id');
        $employee = $this->employeeModel->getByUserId($userId);

        if (!$employee) {
            return redirect()->to('/profile')->with('error', 'Data profil tidak ditemukan.');
        }

        $rules = [
            'name'    => 'required|min_length[3]|max_length[100]',
            'phone'   => 'permit_empty|max_length[20]',
            'address' => 'permit_empty',
            'photo'   => 'if_exist|is_image[photo]|max_size[photo,2048]|mime_in[photo,image/jpg,image/jpeg,image/png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Update user name
        $this->userModel->update($userId, ['name' => $this->request->getPost('name')]);

        // Update session name
        session()->set('name', $this->request->getPost('name'));

        // Handle photo
        $photoName = $employee['photo'];
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            if ($photoName && file_exists(FCPATH . 'uploads/employees/' . $photoName)) {
                unlink(FCPATH . 'uploads/employees/' . $photoName);
            }
            $photoName = $photo->getRandomName();
            $photo->move(FCPATH . 'uploads/employees', $photoName);
        }

        $this->employeeModel->update($employee['id'], [
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
            'photo'   => $photoName,
        ]);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
