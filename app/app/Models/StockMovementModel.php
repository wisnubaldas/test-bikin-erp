<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovementModel extends Model
{
    protected $table         = 'stock_movements';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'item_id',
        'warehouse_id',
        'reference_type',
        'reference_id',
        'movement_type',
        'quantity',
        'balance_after',
        'description',
        'created_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    public function record(
        int $itemId,
        int $warehouseId,
        string $referenceType,
        int $referenceId,
        string $movementType,
        float $quantity,
        float $balanceAfter,
        ?string $description = null
    ): void {
        $this->insert([
            'item_id'        => $itemId,
            'warehouse_id'   => $warehouseId,
            'reference_type' => $referenceType,
            'reference_id'   => $referenceId,
            'movement_type'  => $movementType,
            'quantity'       => $quantity,
            'balance_after'  => $balanceAfter,
            'description'    => $description,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);
    }

    public function getStockCard(int $itemId, int $warehouseId): array
    {
        return $this->where([
            'item_id'      => $itemId,
            'warehouse_id' => $warehouseId,
        ])
            ->orderBy('created_at', 'ASC')
            ->findAll();
    }
}
