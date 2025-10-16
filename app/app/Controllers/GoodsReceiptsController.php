<?php

namespace App\Controllers;

use App\Models\GoodsReceiptItemModel;
use App\Models\GoodsReceiptModel;
use App\Models\ItemStockModel;
use App\Models\PurchaseOrderItemModel;
use App\Models\PurchaseOrderModel;
use App\Models\StockMovementModel;
use CodeIgniter\Database\Exceptions\DataException;
use Throwable;

class GoodsReceiptsController extends BaseController
{
    private GoodsReceiptModel $receipts;
    private GoodsReceiptItemModel $receiptItems;
    private PurchaseOrderModel $orders;
    private PurchaseOrderItemModel $orderItems;
    private ItemStockModel $stocks;
    private StockMovementModel $movements;

    public function __construct()
    {
        helper(['number']);
        $this->receipts     = new GoodsReceiptModel();
        $this->receiptItems = new GoodsReceiptItemModel();
        $this->orders       = new PurchaseOrderModel();
        $this->orderItems   = new PurchaseOrderItemModel();
        $this->stocks       = new ItemStockModel();
        $this->movements    = new StockMovementModel();
    }

    public function index()
    {
        $receipts = $this->receipts->withRelations()
            ->orderBy('goods_receipts.created_at', 'DESC')
            ->findAll();

        return view('goods_receipts/index', [
            'receipts' => $receipts,
            'user'     => $this->session->get('user'),
        ]);
    }

    public function create()
    {
        $approvedOrders = $this->orders->withRelations()
            ->where('purchase_orders.status', PurchaseOrderModel::STATUS_APPROVED)
            ->orderBy('purchase_orders.created_at', 'DESC')
            ->findAll();

        return view('goods_receipts/create', [
            'orders' => $approvedOrders,
            'user'   => $this->session->get('user'),
        ]);
    }

    public function store()
    {
        $rules = [
            'purchase_order_id' => 'required|is_not_unique[purchase_orders.id]',
            'items'             => 'required',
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

        $purchaseOrderId = (int) $this->request->getPost('purchase_order_id');
        $order           = $this->orders->find($purchaseOrderId);

        if (! $order || $order['status'] !== PurchaseOrderModel::STATUS_APPROVED) {
            $message = 'Purchase Order belum disetujui atau tidak ditemukan.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => $message,
                ]);
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        $itemsInput = $this->request->getPost('items');
        if (! is_array($itemsInput) || count($itemsInput) === 0) {
            $message = 'Minimal satu item harus diterima.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 'error',
                    'message' => $message,
                ]);
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        $grnNumber = $this->generateDocumentNumber('GR', 'goods_receipts', 'grn_number');

        $db = db_connect();
        $db->transStart();

        try {
            $receiptId = $this->receipts->insert([
                'grn_number'        => $grnNumber,
                'purchase_order_id' => $purchaseOrderId,
                'warehouse_id'      => $order['warehouse_id'],
                'received_by'       => $this->session->get('user')['id'] ?? null,
                'status'            => 'pending',
                'total_amount'      => 0,
                'notes'             => $this->request->getPost('notes'),
            ]);

            $totalAmount = 0;
            foreach ($itemsInput as $itemRow) {
                if (empty($itemRow['item_id'])) {
                    continue;
                }

                $quantity = (float) ($itemRow['quantity'] ?? 0);
                $price    = (float) ($itemRow['price'] ?? 0);

                if ($quantity <= 0) {
                    continue;
                }

                $subtotal = $quantity * $price;
                $totalAmount += $subtotal;

                $this->receiptItems->insert([
                    'goods_receipt_id' => $receiptId,
                    'item_id'          => (int) $itemRow['item_id'],
                    'quantity'         => $quantity,
                    'price'            => $price,
                    'subtotal'         => $subtotal,
                ]);
            }

            if ($totalAmount <= 0) {
                throw new DataException('Total penerimaan tidak valid.');
            }

            $this->receipts->update($receiptId, [
                'total_amount' => $totalAmount,
            ]);

            $db->transComplete();
        } catch (Throwable $e) {
            $db->transRollback();

            $message = 'Gagal menyimpan Goods Receipt: ' . $e->getMessage();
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
                'message'  => 'Goods Receipt berhasil dibuat.',
                'redirect' => base_url('goods-receipts'),
            ]);
        }

        return redirect()->to('/goods-receipts')->with('success', 'Goods Receipt berhasil dibuat.');
    }

    public function show(int $id)
    {
        $receipt = $this->receipts->withRelations()->find($id);

        if (! $receipt) {
            return redirect()->to('/goods-receipts')->with('error', 'Goods Receipt tidak ditemukan.');
        }

        $items = $this->receiptItems->forReceipt($id);

        return view('goods_receipts/show', [
            'receipt' => $receipt,
            'items'   => $items,
            'user'    => $this->session->get('user'),
        ]);
    }

    public function approve(int $id)
    {
        $receipt = $this->receipts->find($id);

        if (! $receipt) {
            return redirect()->back()->with('error', 'Goods Receipt tidak ditemukan.');
        }

        if ($receipt['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Goods Receipt tidak dalam status menunggu persetujuan.');
        }

        $items     = $this->receiptItems->where('goods_receipt_id', $id)->findAll();
        $warehouse = (int) $receipt['warehouse_id'];

        $db = db_connect();
        $db->transStart();

        try {
            foreach ($items as $item) {
                $newQty = $this->stocks->adjustStock($item['item_id'], $warehouse, $item['quantity']);
                $this->movements->record(
                    $item['item_id'],
                    $warehouse,
                    'GRN',
                    $id,
                    'in',
                    $item['quantity'],
                    $newQty,
                    'Goods Receipt ' . $receipt['grn_number']
                );
            }

            $this->receipts->update($id, [
                'status'      => 'approved',
                'approved_by' => $this->session->get('user')['id'] ?? null,
                'approved_at' => date('Y-m-d H:i:s'),
            ]);

            $this->orders->update($receipt['purchase_order_id'], [
                'status' => PurchaseOrderModel::STATUS_COMPLETED,
            ]);

            $db->transComplete();
        } catch (Throwable $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal menyetujui GRN: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Goods Receipt disetujui dan stok telah diperbarui.');
    }

    public function reject(int $id)
    {
        $receipt = $this->receipts->find($id);

        if (! $receipt) {
            return redirect()->back()->with('error', 'Goods Receipt tidak ditemukan.');
        }

        if ($receipt['status'] !== 'pending') {
            return redirect()->back()->with('error', 'Goods Receipt tidak dalam status menunggu persetujuan.');
        }

        $this->receipts->update($id, [
            'status'      => 'rejected',
            'approved_by' => $this->session->get('user')['id'] ?? null,
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Goods Receipt telah ditolak.');
    }
}
