<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemStockModel extends Model
{
    protected $table         = 'item_stocks';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'item_id',
        'warehouse_id',
        'quantity',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function getStock(int $itemId, int $warehouseId): float
    {
        $row = $this->where([
            'item_id'      => $itemId,
            'warehouse_id' => $warehouseId,
        ])->first();

        return (float) ($row['quantity'] ?? 0);
    }

    public function adjustStock(int $itemId, int $warehouseId, float $quantity): float
    {
        $builder = $this->builder();
        $row     = $builder->where([
            'item_id'      => $itemId,
            'warehouse_id' => $warehouseId,
        ])->get()->getRowArray();

        if ($row === null) {
            $this->insert([
                'item_id'      => $itemId,
                'warehouse_id' => $warehouseId,
                'quantity'     => $quantity,
            ]);

            return $quantity;
        }

        $newQty = ((float) $row['quantity']) + $quantity;
        $this->update($row['id'], ['quantity' => $newQty]);

        return $newQty;
    }
}
