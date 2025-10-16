<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SupplierSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $suppliers = [
            [
                'name'         => 'PT Sumber Sinar',
                'contact_name' => 'Budi Santoso',
                'email'        => 'kontak@sumbersinar.co.id',
                'phone'        => '021-555-8899',
                'address'      => 'Kawasan Industri Jababeka Blok A1, Cikarang',
                'tax_number'   => '01.234.567.8-901.000',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'name'         => 'CV Mitra Elektrik',
                'contact_name' => 'Siti Aminah',
                'email'        => 'sales@mitraelektrik.com',
                'phone'        => '022-7654-321',
                'address'      => 'Jl. Pajajaran No. 12, Bandung',
                'tax_number'   => '02.345.678.9-012.000',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        $this->db->table('suppliers')->insertBatch($suppliers);
    }
}
