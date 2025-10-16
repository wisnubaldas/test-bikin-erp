<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $roleRows = $this->db->table('roles')
            ->whereIn('slug', ['admin', 'manager', 'staff'])
            ->get()
            ->getResultArray();

        $roles = array_column($roleRows, 'id', 'slug');
        $now   = date('Y-m-d H:i:s');

        $users = [
            [
                'username'      => 'admin',
                'password_hash' => password_hash('Admin@123', PASSWORD_DEFAULT),
                'full_name'     => 'System Administrator',
                'email'         => 'admin@example.com',
                'role_id'       => $roles['admin'] ?? null,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'manager',
                'password_hash' => password_hash('Manager@123', PASSWORD_DEFAULT),
                'full_name'     => 'Operational Manager',
                'email'         => 'manager@example.com',
                'role_id'       => $roles['manager'] ?? $roles['admin'] ?? null,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'staff',
                'password_hash' => password_hash('Staff@123', PASSWORD_DEFAULT),
                'full_name'     => 'Warehouse Staff',
                'email'         => 'staff@example.com',
                'role_id'       => $roles['staff'] ?? null,
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $users = array_filter($users, static fn ($user) => ! empty($user['role_id']));

        if (! empty($users)) {
            $this->db->table('users')->insertBatch($users);
        }
    }
}
