<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Administrator',
                'email'      => 'admin@company.com',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Khanza Haura',
                'email'      => 'khanza@company.com',
                'password'   => password_hash('pegawai123', PASSWORD_DEFAULT),
                'role'       => 'pegawai',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Kurnia Alif',
                'email'      => 'kurnia@company.com',
                'password'   => password_hash('pegawai123', PASSWORD_DEFAULT),
                'role'       => 'pegawai',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
