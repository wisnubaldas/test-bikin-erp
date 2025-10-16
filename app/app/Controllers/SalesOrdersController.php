<?php

namespace App\Controllers;

use App\Models\CustomerModel;
use App\Models\ItemModel;
use App\Models\ItemStockModel;
use App\Models\SalesOrderItemModel;
use App\Models\SalesOrderModel;
use App\Models\WarehouseModel;
use Throwable;

class SalesOrdersController extends BaseController
{
    private SalesOrderModel $orders;
    private SalesOrderItemModel $orderItems;
    private CustomerModel $customers;
    private WarehouseModel $warehouses;
    private ItemModel $items;
    private ItemStockModel $stocks;

    public function __construct()
    {
        helper(['number']);
        $this->orders     = new SalesOrderModel();
        $this->orderItems = new SalesOrderItemModel();
        $this->customers  = new CustomerModel();
        $this->warehouses = new WarehouseModel();
        $this->items      = new ItemModel();
        $this->stocks     = new ItemStockModel();
    }

    public function index()
    {
        $orders = $this->orders->withRelations()
            ->orderBy('sales_orders.created_at', 'DESC')
            ->findAll();

        return view('sales_orders/index', [
            'orders' => $orders,
            'user'   => $this->session->get('user'),
        ]);
    }

    public function create()
    {
        return view('sales_orders/create', [
            'customers'  => $this->customers->orderBy('name')->findAll(),
            'warehouses' => $this->warehouses->orderBy('name')->findAll(),
            'items'      => $this->items->orderBy('name')->findAll(),
            'user'       => $this->session->get('user'),
        ]);
    }

    public function store()
    {
        $rules = [
            'customer_id'  => 'required|is_not_unique[customers.id]',
            'warehouse_id' => 'required|is_not_unique[warehouses.id]',
            'items'        => 'required',
        ];

        if (! $this->validate($rules)) {
            $errors = $this->validator->getErrors();
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status' => 'error',
                    'errors' => $errors,
                ]);
            }

            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $itemsInput = $this->request->getPost('items');
        if (! is_array($itemsInput) || count($itemsInput) === 0) {
            $message = 'Minimal satu item harus ditambahkan.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 'error',
                    'message' => $message,
                ]);
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        $soNumber = $this->generateDocumentNumber('SO', 'sales_orders', 'so_number');

        $db = db_connect();
        $db->transStart();

        try {
            $orderId = $this->orders->insert([
                'so_number'     => $soNumber,
                'customer_id'   => (int) $this->request->getPost('customer_id'),
                'warehouse_id'  => (int) $this->request->getPost('warehouse_id'),
                'requested_by'  => (int) ($this->session->get('user')['id'] ?? 0),
                'status'        => SalesOrderModel::STATUS_PENDING,
                'total_amount'  => 0,
                'notes'         => $this->request->getPost('notes'),
            ]);

            $totalAmount = 0;
            foreach ($itemsInput as $itemRow) {
                if (empty($itemRow['item_id'])) {
                    continue;
                }

                $quantity = (float) ($itemRow['quantity'] ?? 0);
                $price    = (float) ($itemRow['price'] ?? 0);

                if ($quantity <= 0 || $price < 0) {
                    continue;
                }

                $subtotal = $quantity * $price;
                $totalAmount += $subtotal;

                $this->orderItems->insert([
                    'sales_order_id' => $orderId,
                    'item_id'        => (int) $itemRow['item_id'],
                    'quantity'       => $quantity,
                    'price'          => $price,
                    'subtotal'       => $subtotal,
                ]);
            }

            if ($totalAmount <= 0) {
                throw new \RuntimeException('Total nilai SO harus lebih dari 0.');
            }

            $this->orders->update($orderId, [
                'total_amount' => $totalAmount,
            ]);

            $db->transComplete();
        } catch (Throwable $e) {
            $db->transRollback();
            $message = 'Gagal menyimpan Sales Order: ' . $e->getMessage();

            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'message' => $message,
                ]);
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'   => 'success',
                'message'  => 'Sales Order berhasil dibuat.',
                'redirect' => base_url('sales-orders'),
            ]);
        }

        return redirect()->to('/sales-orders')->with('success', 'Sales Order berhasil dibuat.');
    }

    public function show(int $id)
    {
        $order = $this->orders->withRelations()->find($id);

        if (! $order) {
            return redirect()->to('/sales-orders')->with('error', 'Sales Order tidak ditemukan.');
        }

        $items = $this->orderItems->forOrder($id);

        return view('sales_orders/show', [
            'order' => $order,
            'items' => $items,
            'user'  => $this->session->get('user'),
        ]);
    }

    public function approve(int $id)
    {
        $order = $this->orders->find($id);

        if (! $order) {
            return redirect()->back()->with('error', 'Sales Order tidak ditemukan.');
        }

        if ($order['status'] !== SalesOrderModel::STATUS_PENDING) {
            return redirect()->back()->with('error', 'Sales Order tidak dalam status menunggu persetujuan.');
        }

        $this->orders->update($id, [
            'status'      => SalesOrderModel::STATUS_APPROVED,
            'approved_by' => $this->session->get('user')['id'] ?? null,
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Sales Order telah disetujui.');
    }

    public function reject(int $id)
    {
        $order = $this->orders->find($id);

        if (! $order) {
            return redirect()->back()->with('error', 'Sales Order tidak ditemukan.');
        }

        if ($order['status'] !== SalesOrderModel::STATUS_PENDING) {
            return redirect()->back()->with('error', 'Sales Order tidak dalam status menunggu persetujuan.');
        }

        $this->orders->update($id, [
            'status'      => SalesOrderModel::STATUS_REJECTED,
            'approved_by' => $this->session->get('user')['id'] ?? null,
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Sales Order telah ditolak.');
    }

    public function items(int $id)
    {
        $order = $this->orders->withRelations()->find($id);

        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Sales Order tidak ditemukan.',
            ]);
        }

        $items = $this->orderItems->forOrder($id);
        foreach ($items as &$item) {
            $item['current_stock'] = $this->stocks->getStock((int) $item['item_id'], (int) $order['warehouse_id']);
        }
        unset($item);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'order' => $order,
                'items' => $items,
            ],
        ]);
    }
}
