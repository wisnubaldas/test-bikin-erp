<?php

namespace App\Models;

use CodeIgniter\Model;

class SalesOrderModel extends Model
{
    protected $table         = 'sales_orders';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'so_number',
        'customer_id',
        'warehouse_id',
        'requested_by',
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

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_PENDING   = 'pending';
    public const STATUS_APPROVED  = 'approved';
    public const STATUS_REJECTED  = 'rejected';
    public const STATUS_COMPLETED = 'completed';

    public function withRelations(): self
    {
        return $this->select('sales_orders.*, customers.name AS customer_name, warehouses.name AS warehouse_name, requester.full_name AS requester_name, approver.full_name AS approver_name')
            ->join('customers', 'customers.id = sales_orders.customer_id')
            ->join('warehouses', 'warehouses.id = sales_orders.warehouse_id')
            ->join('users AS requester', 'requester.id = sales_orders.requested_by')
            ->join('users AS approver', 'approver.id = sales_orders.approved_by', 'left');
    }
}
