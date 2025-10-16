<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $customers = [
            [
                'name'         => 'PT Cahaya Abadi',
                'contact_name' => 'Hendra Wijaya',
                'email'        => 'hendra@cahayaabadi.com',
                'phone'        => '021-3344-5566',
                'address'      => 'Jl. Gatot Subroto No. 55, Jakarta',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'name'         => 'CV Sinar Gemilang',
                'contact_name' => 'Dewi Lestari',
                'email'        => 'dewi@sinargemilang.co.id',
                'phone'        => '031-7788-990',
                'address'      => 'Jl. Ahmad Yani No. 100, Surabaya',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        $this->db->table('customers')->insertBatch($customers);
    }
}
