<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\DepartmentModel;
use App\Models\PositionModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $employeeModel   = new EmployeeModel();
        $departmentModel = new DepartmentModel();
        $positionModel   = new PositionModel();
        $userModel       = new UserModel();

        $data = [
            'title'           => 'Dashboard',
            'totalEmployees'  => $employeeModel->countAll(),
            'totalDepartments'=> $departmentModel->countAll(),
            'totalPositions'  => $positionModel->countAll(),
            'recentEmployees' => $employeeModel->getAllWithRelations('', 0),
        ];

        return view('dashboard/index', $data);
    }
}
