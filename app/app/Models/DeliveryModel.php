<?php

namespace App\Models;

use CodeIgniter\Model;

class DeliveryModel extends Model
{
    protected $table         = 'deliveries';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'delivery_number',
        'sales_order_id',
        'warehouse_id',
        'delivered_by',
        'approved_by',
        'status',
        'notes',
        'approved_at',
        'created_at',
        'updated_at',
    ];
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    public const STATUS_DRAFT    = 'draft';
    public const STATUS_PENDING  = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public function withRelations(): self
    {
        return $this->select('deliveries.*, sales_orders.so_number, customers.name AS customer_name, warehouses.name AS warehouse_name, deliverer.full_name AS delivered_by_name, approver.full_name AS approver_name')
            ->join('sales_orders', 'sales_orders.id = deliveries.sales_order_id')
            ->join('customers', 'customers.id = sales_orders.customer_id')
            ->join('warehouses', 'warehouses.id = deliveries.warehouse_id')
            ->join('users AS deliverer', 'deliverer.id = deliveries.delivered_by', 'left')
            ->join('users AS approver', 'approver.id = deliveries.approved_by', 'left');
    }
}
