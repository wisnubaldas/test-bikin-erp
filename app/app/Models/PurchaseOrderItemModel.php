<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderItemModel extends Model
{
    protected $table         = 'purchase_order_items';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'purchase_order_id',
        'item_id',
        'description',
        'quantity',
        'price',
        'subtotal',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function forOrder(int $orderId): array
    {
        return $this->select('purchase_order_items.*, items.name AS item_name, items.unit AS item_unit, items.sku AS item_sku')
            ->join('items', 'items.id = purchase_order_items.item_id')
            ->where('purchase_order_id', $orderId)
            ->findAll();
    }
}
