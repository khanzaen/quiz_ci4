<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'user_id'       => 2,
                'department_id' => 1,
                'position_id'   => 1,
                'nip'           => 'EMP001',
                'gender'        => 'L',
                'phone'         => '081234567890',
                'address'       => 'Jl. Merdeka No. 10, Jakarta',
                'salary'        => 8500000,
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'       => 3,
                'department_id' => 2,
                'position_id'   => 3,
                'nip'           => 'EMP002',
                'gender'        => 'P',
                'phone'         => '089876543210',
                'address'       => 'Jl. Sudirman No. 5, Bandung',
                'salary'        => 7000000,
                'created_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('employees')->insertBatch($data);
    }
}
