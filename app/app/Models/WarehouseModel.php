<?php

namespace App\Models;

use CodeIgniter\Model;

class WarehouseModel extends Model
{
    protected $table         = 'warehouses';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'code',
        'name',
        'address',
        'description',
        'is_default',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function getDefaultWarehouse(): ?array
    {
        return $this->where('is_default', 1)->first();
    }
}
