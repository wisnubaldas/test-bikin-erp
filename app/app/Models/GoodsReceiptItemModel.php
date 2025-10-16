<?php

namespace App\Models;

use CodeIgniter\Model;

class GoodsReceiptItemModel extends Model
{
    protected $table         = 'goods_receipt_items';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'goods_receipt_id',
        'item_id',
        'quantity',
        'price',
        'subtotal',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function forReceipt(int $receiptId): array
    {
        return $this->select('goods_receipt_items.*, items.name AS item_name, items.unit AS item_unit, items.sku AS item_sku')
            ->join('items', 'items.id = goods_receipt_items.item_id')
            ->where('goods_receipt_id', $receiptId)
            ->findAll();
    }
}
