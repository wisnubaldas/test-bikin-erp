<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderModel extends Model
{
    protected $table         = 'purchase_orders';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'po_number',
        'supplier_id',
        'warehouse_id',
        'requested_by',
        'approved_by',
        'status',
        'total_amount',
        'approval_required',
        'notes',
        'approved_at',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public const STATUS_DRAFT           = 'draft';
    public const STATUS_PENDING         = 'pending';
    public const STATUS_APPROVED        = 'approved';
    public const STATUS_REJECTED        = 'rejected';
    public const STATUS_COMPLETED       = 'completed';

    public function withRelations(): self
    {
        return $this->select('purchase_orders.*, suppliers.name AS supplier_name, warehouses.name AS warehouse_name, requester.full_name AS requester_name, approver.full_name AS approver_name')
            ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id')
            ->join('warehouses', 'warehouses.id = purchase_orders.warehouse_id')
            ->join('users AS requester', 'requester.id = purchase_orders.requested_by')
            ->join('users AS approver', 'approver.id = purchase_orders.approved_by', 'left');
    }
}
