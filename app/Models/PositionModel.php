<?php

namespace App\Models;

use CodeIgniter\Model;

class PositionModel extends Model
{
    protected $table         = 'positions';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['position_name'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'position_name' => 'required|min_length[2]|max_length[100]',
    ];
}
