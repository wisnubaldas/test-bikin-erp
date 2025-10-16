<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\PurchaseOrderItemModel;
use App\Models\PurchaseOrderModel;
use App\Models\SupplierModel;
use App\Models\WarehouseModel;
use CodeIgniter\Database\Exceptions\DataException;
use Throwable;

class PurchaseOrdersController extends BaseController
{
    private PurchaseOrderModel $orders;
    private PurchaseOrderItemModel $orderItems;
    private SupplierModel $suppliers;
    private WarehouseModel $warehouses;
    private ItemModel $items;

    public function __construct()
    {
        helper(['number', 'array']);
        $this->orders     = new PurchaseOrderModel();
        $this->orderItems = new PurchaseOrderItemModel();
        $this->suppliers  = new SupplierModel();
        $this->warehouses = new WarehouseModel();
        $this->items      = new ItemModel();
    }

    public function index()
    {
        $orders = $this->orders->withRelations()
            ->orderBy('purchase_orders.created_at', 'DESC')
            ->findAll();

        return view('purchase_orders/index', [
            'orders' => $orders,
            'user'   => $this->session->get('user'),
        ]);
    }

    public function create()
    {
        return view('purchase_orders/create', [
            'suppliers'  => $this->suppliers->orderBy('name')->findAll(),
            'warehouses' => $this->warehouses->orderBy('name')->findAll(),
            'items'      => $this->items->orderBy('name')->findAll(),
            'user'       => $this->session->get('user'),
        ]);
    }

    public function store()
    {
        $rules = [
            'supplier_id'  => 'required|is_not_unique[suppliers.id]',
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

        $poNumber = $this->generateDocumentNumber('PO', 'purchase_orders', 'po_number');

        $db = db_connect();
        $db->transStart();

        try {
            $orderId = $this->orders->insert([
                'po_number'        => $poNumber,
                'supplier_id'      => (int) $this->request->getPost('supplier_id'),
                'warehouse_id'     => (int) $this->request->getPost('warehouse_id'),
                'requested_by'     => (int) ($this->session->get('user')['id'] ?? 0),
                'status'           => PurchaseOrderModel::STATUS_PENDING,
                'approval_required'=> 0,
                'total_amount'     => 0,
                'notes'            => $this->request->getPost('notes'),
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
                    'purchase_order_id' => $orderId,
                    'item_id'           => (int) $itemRow['item_id'],
                    'quantity'          => $quantity,
                    'price'             => $price,
                    'subtotal'          => $subtotal,
                ]);
            }

            if ($totalAmount <= 0) {
                throw new DataException('Total nilai PO harus lebih dari 0.');
            }

            $approvalRequired = $totalAmount >= 10000000;

            $this->orders->update($orderId, [
                'total_amount'      => $totalAmount,
                'approval_required' => $approvalRequired ? 1 : 0,
            ]);

            $db->transComplete();
        } catch (Throwable $e) {
            $db->transRollback();
            $message = 'Gagal menyimpan PO: ' . $e->getMessage();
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
                'message'  => 'Purchase Order berhasil dibuat.',
                'redirect' => base_url('purchase-orders'),
            ]);
        }

        return redirect()->to('/purchase-orders')->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function show(int $id)
    {
        $order = $this->orders->withRelations()->find($id);

        if (! $order) {
            return redirect()->to('/purchase-orders')->with('error', 'Purchase Order tidak ditemukan.');
        }

        $items        = $this->orderItems->forOrder($id);
        $user         = $this->session->get('user');
        $allowApprove = $this->canApprove($order, $user);

        return view('purchase_orders/show', [
            'order'        => $order,
            'items'        => $items,
            'user'         => $user,
            'allowApprove' => $allowApprove,
        ]);
    }

    public function approve(int $id)
    {
        $order = $this->orders->find($id);

        if (! $order) {
            return redirect()->back()->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($order['status'] !== PurchaseOrderModel::STATUS_PENDING) {
            return redirect()->back()->with('error', 'Purchase Order tidak dalam status menunggu persetujuan.');
        }

        $user = $this->session->get('user');

        if (! $this->canApprove($order, $user)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menyetujui PO ini.');
        }

        $this->orders->update($id, [
            'status'      => PurchaseOrderModel::STATUS_APPROVED,
            'approved_by' => $user['id'],
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Purchase Order telah disetujui.');
    }

    public function reject(int $id)
    {
        $order = $this->orders->find($id);

        if (! $order) {
            return redirect()->back()->with('error', 'Purchase Order tidak ditemukan.');
        }

        if ($order['status'] !== PurchaseOrderModel::STATUS_PENDING) {
            return redirect()->back()->with('error', 'Purchase Order tidak dalam status menunggu persetujuan.');
        }

        $user = $this->session->get('user');

        if (! $this->canApprove($order, $user)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki izin untuk menolak PO ini.');
        }

        $this->orders->update($id, [
            'status'      => PurchaseOrderModel::STATUS_REJECTED,
            'approved_by' => $user['id'],
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Purchase Order telah ditolak.');
    }

    public function items(int $id)
    {
        $order = $this->orders->withRelations()->find($id);

        if (! $order) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Purchase Order tidak ditemukan.',
            ]);
        }

        $items = $this->orderItems->forOrder($id);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'order' => $order,
                'items' => $items,
            ],
        ]);
    }

    private function canApprove(array $order, ?array $user): bool
    {
        if (! $user) {
            return false;
        }

        $role     = $user['role_slug'] ?? 'staff';
        $required = (int) ($order['approval_required'] ?? 0) === 1;

        if ($required && $role === 'staff') {
            return false;
        }

        if ($order['status'] !== PurchaseOrderModel::STATUS_PENDING) {
            return false;
        }

        return true;
    }
}
