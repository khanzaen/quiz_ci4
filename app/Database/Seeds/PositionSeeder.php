<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['position_name' => 'Software Engineer', 'created_at' => date('Y-m-d H:i:s')],
            ['position_name' => 'Project Manager', 'created_at' => date('Y-m-d H:i:s')],
            ['position_name' => 'HR Specialist', 'created_at' => date('Y-m-d H:i:s')],
            ['position_name' => 'Finance Analyst', 'created_at' => date('Y-m-d H:i:s')],
            ['position_name' => 'Marketing Executive', 'created_at' => date('Y-m-d H:i:s')],
            ['position_name' => 'Staff Operasional', 'created_at' => date('Y-m-d H:i:s')],
            ['position_name' => 'Direktur', 'created_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('positions')->insertBatch($data);
    }
}
