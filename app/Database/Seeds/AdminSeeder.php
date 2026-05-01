<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $exists = $this->db->table('admins')
            ->where('username', 'admin')
            ->countAllResults();

        if ($exists > 0) {
            return;
        }

        $this->db->table('admins')->insert([
            'name' => 'Administrator E-RANDIS',
            'username' => 'admin',
            'email' => 'admin@erandis.local',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role' => 'Admin',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
