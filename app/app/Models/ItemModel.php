<?php

namespace App\Models;

use CodeIgniter\Model;

class ItemModel extends Model
{
    protected $table         = 'items';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'sku',
        'name',
        'description',
        'unit',
        'minimum_stock',
        'default_purchase_price',
        'default_sale_price',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function withStocks(): self
    {
        return $this->select('items.*, COALESCE(SUM(item_stocks.quantity), 0) AS total_stock')
            ->join('item_stocks', 'item_stocks.item_id = items.id', 'left')
            ->groupBy('items.id');
    }
}
