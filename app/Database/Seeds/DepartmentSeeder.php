<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['department_name' => 'Teknologi Informasi', 'created_at' => date('Y-m-d H:i:s')],
            ['department_name' => 'Sumber Daya Manusia', 'created_at' => date('Y-m-d H:i:s')],
            ['department_name' => 'Keuangan & Akuntansi', 'created_at' => date('Y-m-d H:i:s')],
            ['department_name' => 'Pemasaran & Penjualan', 'created_at' => date('Y-m-d H:i:s')],
            ['department_name' => 'Operasional', 'created_at' => date('Y-m-d H:i:s')],
        ];

        $this->db->table('departments')->insertBatch($data);
    }
}
