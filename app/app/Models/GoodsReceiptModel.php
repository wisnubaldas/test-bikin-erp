<?php

namespace App\Models;

use CodeIgniter\Model;

class GoodsReceiptModel extends Model
{
    protected $table         = 'goods_receipts';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'grn_number',
        'purchase_order_id',
        'warehouse_id',
        'received_by',
        'approved_by',
        'status',
        'total_amount',
        'notes',
        'approved_at',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public function withRelations(): self
    {
        return $this->select('goods_receipts.*, purchase_orders.po_number, suppliers.name AS supplier_name, warehouses.name AS warehouse_name, receiver.full_name AS receiver_name, approver.full_name AS approver_name')
            ->join('purchase_orders', 'purchase_orders.id = goods_receipts.purchase_order_id')
            ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id')
            ->join('warehouses', 'warehouses.id = goods_receipts.warehouse_id')
            ->join('users AS receiver', 'receiver.id = goods_receipts.received_by', 'left')
            ->join('users AS approver', 'approver.id = goods_receipts.approved_by', 'left');
    }
}
