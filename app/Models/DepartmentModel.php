<?php

namespace App\Models;

use CodeIgniter\Model;

class DepartmentModel extends Model
{
    protected $table         = 'departments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['department_name'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'department_name' => 'required|min_length[3]|max_length[100]',
    ];
}
