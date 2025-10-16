<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run()
    {
        $now   = date('Y-m-d H:i:s');
        $items = [
            [
                'sku'                    => 'SKU-001',
                'name'                   => 'Kabel Listrik 10m',
                'description'            => 'Kabel listrik standar panjang 10 meter.',
                'unit'                   => 'roll',
                'minimum_stock'          => 10,
                'default_purchase_price' => 120000,
                'default_sale_price'     => 150000,
                'created_at'             => $now,
                'updated_at'             => $now,
            ],
            [
                'sku'                    => 'SKU-002',
                'name'                   => 'Lampu LED 15W',
                'description'            => 'Lampu LED hemat energi 15 watt.',
                'unit'                   => 'pcs',
                'minimum_stock'          => 50,
                'default_purchase_price' => 25000,
                'default_sale_price'     => 35000,
                'created_at'             => $now,
                'updated_at'             => $now,
            ],
            [
                'sku'                    => 'SKU-003',
                'name'                   => 'Panel Surya 100W',
                'description'            => 'Panel surya untuk sistem tenaga surya kecil.',
                'unit'                   => 'pcs',
                'minimum_stock'          => 5,
                'default_purchase_price' => 1200000,
                'default_sale_price'     => 1500000,
                'created_at'             => $now,
                'updated_at'             => $now,
            ],
        ];

        $this->db->table('items')->insertBatch($items);

        $warehouses = $this->db->table('warehouses')->get()->getResultArray();
        $itemsRows  = $this->db->table('items')->get()->getResultArray();

        $stocks = [];
        foreach ($itemsRows as $item) {
            foreach ($warehouses as $warehouse) {
                $stocks[] = [
                    'item_id'      => $item['id'],
                    'warehouse_id' => $warehouse['id'],
                    'quantity'     => 0,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }

        if (! empty($stocks)) {
            $this->db->table('item_stocks')->insertBatch($stocks);
        }
    }
}
