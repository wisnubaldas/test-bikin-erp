<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run()
    {
        $this->call('RoleSeeder');
        $this->call('UserSeeder');
        $this->call('WarehouseSeeder');
        $this->call('ItemSeeder');
        $this->call('SupplierSeeder');
        $this->call('CustomerSeeder');
    }
}
