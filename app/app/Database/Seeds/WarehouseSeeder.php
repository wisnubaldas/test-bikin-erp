<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WarehouseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $warehouses = [
            [
                'code'        => 'WH-001',
                'name'        => 'Gudang Utama',
                'address'     => 'Jl. Industri No. 1, Jakarta',
                'description' => 'Gudang pusat untuk penyimpanan utama.',
                'is_default'  => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'code'        => 'WH-002',
                'name'        => 'Gudang Cabang',
                'address'     => 'Jl. Raya No. 88, Bandung',
                'description' => 'Gudang cabang untuk wilayah Jawa Barat.',
                'is_default'  => 0,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        $this->db->table('warehouses')->insertBatch($warehouses);
    }
}
