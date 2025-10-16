<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\DeliveryModel;
use App\Models\GoodsReceiptModel;
use App\Models\ItemModel;
use App\Models\PurchaseOrderModel;
use App\Models\SalesOrderModel;
use App\Models\SupplierModel;
use App\Models\WarehouseModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $itemModel        = new ItemModel();
        $supplierModel    = new SupplierModel();
        $customerModel    = new CustomerModel();
        $warehouseModel   = new WarehouseModel();
        $poModel          = new PurchaseOrderModel();
        $grnModel         = new GoodsReceiptModel();
        $soModel          = new SalesOrderModel();
        $deliveryModel    = new DeliveryModel();

        $totals = [
            'items'       => $itemModel->countAll(),
            'suppliers'   => $supplierModel->countAll(),
            'customers'   => $customerModel->countAll(),
            'warehouses'  => $warehouseModel->countAll(),
            'purchaseOrders' => $poModel->where('status', 'approved')->countAllResults(),
            'goodsReceipts'  => $grnModel->where('status', 'approved')->countAllResults(),
            'salesOrders'    => $soModel->where('status', 'approved')->countAllResults(),
            'deliveries'     => $deliveryModel->where('status', 'approved')->countAllResults(),
        ];

        $lowStocks = $itemModel->withStocks()
            ->having('total_stock < minimum_stock')
            ->orderBy('total_stock', 'ASC')
            ->findAll(10);

        return view('dashboard/index', [
            'totals'     => $totals,
            'lowStocks'  => $lowStocks,
            'user'       => $this->session->get('user'),
        ]);
    }
}
