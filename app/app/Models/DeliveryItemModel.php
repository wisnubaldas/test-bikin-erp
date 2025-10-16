<?php

namespace App\Models;

use CodeIgniter\Model;

class DeliveryItemModel extends Model
{
    protected $table         = 'delivery_items';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'delivery_id',
        'item_id',
        'quantity',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function forDelivery(int $deliveryId): array
    {
        return $this->select('delivery_items.*, items.name AS item_name, items.unit AS item_unit, items.sku AS item_sku')
            ->join('items', 'items.id = delivery_items.item_id')
            ->where('delivery_id', $deliveryId)
            ->findAll();
    }
}
