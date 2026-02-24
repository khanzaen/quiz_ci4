<?php

namespace App\Controllers\Api;

use App\Models\EmployeeModel;
use App\Models\UserModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;
use CodeIgniter\RESTful\ResourceController;

class EmployeeApiController extends ResourceController
{
    protected $modelName = EmployeeModel::class;
    protected $format    = 'json';

    protected UserModel       $userModel;
    protected DepartmentModel $departmentModel;
    protected PositionModel   $positionModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->departmentModel = new DepartmentModel();
        $this->positionModel   = new PositionModel();
    }

    /**
     * GET /api/employees
     */
    public function index()
    {
        $employeeModel = new EmployeeModel();
        $employees     = $employeeModel->getAllWithRelations();

        return $this->respond([
            'status'  => 'success',
            'message' => 'Data pegawai berhasil diambil.',
            'data'    => $employees,
        ]);
    }

    /**
     * GET /api/employees/{id}
     */
    public function show($id = null)
    {
        $employeeModel = new EmployeeModel();
        $employee      = $employeeModel->getWithRelations((int) $id);

        if (!$employee) {
            return $this->failNotFound('Pegawai dengan ID ' . $id . ' tidak ditemukan.');
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Data pegawai berhasil diambil.',
            'data'    => $employee,
        ]);
    }

    /**
     * POST /api/employees
     */
    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'name'          => 'required|min_length[3]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'password'      => 'required|min_length[6]',
            'nip'           => 'required|is_unique[employees.nip]',
            'department_id' => 'required|integer',
            'position_id'   => 'required|integer',
            'gender'        => 'required|in_list[L,P]',
            'salary'        => 'required',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        $userId = $this->userModel->insert([
            'name'     => $input['name'],
            'email'    => $input['email'],
            'password' => password_hash($input['password'], PASSWORD_DEFAULT),
            'role'     => 'pegawai',
        ]);

        $employeeModel = new EmployeeModel();
        $employeeId = $employeeModel->insert([
            'user_id'       => $userId,
            'department_id' => $input['department_id'],
            'position_id'   => $input['position_id'],
            'nip'           => $input['nip'],
            'gender'        => $input['gender'],
            'phone'         => $input['phone'] ?? null,
            'address'       => $input['address'] ?? null,
            'salary'        => $input['salary'],
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Pegawai berhasil ditambahkan.',
            'data'    => $employeeModel->getWithRelations($employeeId),
        ]);
    }

    /**
     * PUT /api/employees/{id}
     */
    public function update($id = null)
    {
        $employeeModel = new EmployeeModel();
        $employee      = $employeeModel->find((int) $id);

        if (!$employee) {
            return $this->failNotFound('Pegawai dengan ID ' . $id . ' tidak ditemukan.');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

        $rules = [
            'department_id' => 'if_exist|integer',
            'position_id'   => 'if_exist|integer',
            'gender'        => 'if_exist|in_list[L,P]',
        ];

        if (!$this->validate($rules)) {
            return $this->fail($this->validator->getErrors());
        }

        // Update user if name/email provided
        if (isset($input['name']) || isset($input['email'])) {
            $userUpdate = array_filter([
                'name'  => $input['name'] ?? null,
                'email' => $input['email'] ?? null,
            ]);
            $this->userModel->update($employee['user_id'], $userUpdate);
        }

        $employeeUpdate = array_filter([
            'department_id' => $input['department_id'] ?? null,
            'position_id'   => $input['position_id'] ?? null,
            'nip'           => $input['nip'] ?? null,
            'gender'        => $input['gender'] ?? null,
            'phone'         => $input['phone'] ?? null,
            'address'       => $input['address'] ?? null,
            'salary'        => $input['salary'] ?? null,
        ], fn($v) => $v !== null);

        $employeeModel->update($id, $employeeUpdate);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Data pegawai berhasil diperbarui.',
            'data'    => $employeeModel->getWithRelations((int) $id),
        ]);
    }

    /**
     * DELETE /api/employees/{id}
     */
    public function delete($id = null)
    {
        $employeeModel = new EmployeeModel();
        $employee      = $employeeModel->getWithRelations((int) $id);

        if (!$employee) {
            return $this->failNotFound('Pegawai dengan ID ' . $id . ' tidak ditemukan.');
        }

        $employeeModel->delete($id);
        $this->userModel->delete($employee['user_id']);

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => 'Pegawai berhasil dihapus.',
        ]);
    }
}