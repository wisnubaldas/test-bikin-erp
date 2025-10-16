<?php

namespace App\Controllers;

use App\Models\DeliveryItemModel;
use App\Models\DeliveryModel;
use App\Models\ItemStockModel;
use App\Models\SalesOrderItemModel;
use App\Models\SalesOrderModel;
use App\Models\StockMovementModel;
use Throwable;

class DeliveriesController extends BaseController
{
    private DeliveryModel $deliveries;
    private DeliveryItemModel $deliveryItems;
    private SalesOrderModel $salesOrders;
    private SalesOrderItemModel $salesOrderItems;
    private ItemStockModel $stocks;
    private StockMovementModel $movements;

    public function __construct()
    {
        helper(['number']);
        $this->deliveries      = new DeliveryModel();
        $this->deliveryItems   = new DeliveryItemModel();
        $this->salesOrders     = new SalesOrderModel();
        $this->salesOrderItems = new SalesOrderItemModel();
        $this->stocks          = new ItemStockModel();
        $this->movements       = new StockMovementModel();
    }

    public function index()
    {
        $deliveries = $this->deliveries->withRelations()
            ->orderBy('deliveries.created_at', 'DESC')
            ->findAll();

        return view('deliveries/index', [
            'deliveries' => $deliveries,
            'user'       => $this->session->get('user'),
        ]);
    }

    public function create()
    {
        $approvedSalesOrders = $this->salesOrders->withRelations()
            ->where('sales_orders.status', SalesOrderModel::STATUS_APPROVED)
            ->orderBy('sales_orders.created_at', 'DESC')
            ->findAll();

        return view('deliveries/create', [
            'salesOrders' => $approvedSalesOrders,
            'user'        => $this->session->get('user'),
        ]);
    }

    public function store()
    {
        $rules = [
            'sales_order_id' => 'required|is_not_unique[sales_orders.id]',
            'items'          => 'required',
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

        $salesOrderId = (int) $this->request->getPost('sales_order_id');
        $order        = $this->salesOrders->find($salesOrderId);

        if (! $order || $order['status'] !== SalesOrderModel::STATUS_APPROVED) {
            $message = 'Sales Order belum disetujui atau tidak ditemukan.';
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
            $message = 'Minimal satu item harus dikirim.';
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON([
                    'status'  => 'error',
                    'message' => $message,
                ]);
            }

            return redirect()->back()->withInput()->with('error', $message);
        }

        $deliveryNumber = $this->generateDocumentNumber('DO', 'deliveries', 'delivery_number');

        $db = db_connect();
        $db->transStart();

        try {
            $deliveryId = $this->deliveries->insert([
                'delivery_number'  => $deliveryNumber,
                'sales_order_id'   => $salesOrderId,
                'warehouse_id'     => $order['warehouse_id'],
                'delivered_by'     => $this->session->get('user')['id'] ?? null,
                'status'           => DeliveryModel::STATUS_PENDING,
                'notes'            => $this->request->getPost('notes'),
            ]);

            foreach ($itemsInput as $itemRow) {
                if (empty($itemRow['item_id'])) {
                    continue;
                }

                $quantity = (float) ($itemRow['quantity'] ?? 0);

                if ($quantity <= 0) {
                    continue;
                }

                $this->deliveryItems->insert([
                    'delivery_id' => $deliveryId,
                    'item_id'     => (int) $itemRow['item_id'],
                    'quantity'    => $quantity,
                ]);
            }

            if ($this->deliveryItems->where('delivery_id', $deliveryId)->countAllResults() === 0) {
                throw new \RuntimeException('Tidak ada item yang valid untuk dikirim.');
            }

            $db->transComplete();
        } catch (Throwable $e) {
            $db->transRollback();
            $message = 'Gagal menyimpan Delivery Order: ' . $e->getMessage();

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
                'message'  => 'Delivery Order berhasil dibuat.',
                'redirect' => base_url('deliveries'),
            ]);
        }

        return redirect()->to('/deliveries')->with('success', 'Delivery Order berhasil dibuat.');
    }

    public function show(int $id)
    {
        $delivery = $this->deliveries->withRelations()->find($id);

        if (! $delivery) {
            return redirect()->to('/deliveries')->with('error', 'Delivery Order tidak ditemukan.');
        }

        $items = $this->deliveryItems->forDelivery($id);

        return view('deliveries/show', [
            'delivery' => $delivery,
            'items'    => $items,
            'user'     => $this->session->get('user'),
        ]);
    }

    public function approve(int $id)
    {
        $delivery = $this->deliveries->find($id);

        if (! $delivery) {
            return redirect()->back()->with('error', 'Delivery Order tidak ditemukan.');
        }

        if ($delivery['status'] !== DeliveryModel::STATUS_PENDING) {
            return redirect()->back()->with('error', 'Delivery Order tidak dalam status menunggu persetujuan.');
        }

        $items     = $this->deliveryItems->where('delivery_id', $id)->findAll();
        $warehouse = (int) $delivery['warehouse_id'];

        foreach ($items as $item) {
            $currentStock = $this->stocks->getStock($item['item_id'], $warehouse);
            if ($currentStock < $item['quantity']) {
                return redirect()->back()->with('error', 'Stok untuk item ID ' . $item['item_id'] . ' tidak mencukupi.');
            }
        }

        $db = db_connect();
        $db->transStart();

        try {
            foreach ($items as $item) {
                $newQty = $this->stocks->adjustStock($item['item_id'], $warehouse, -1 * $item['quantity']);
                $this->movements->record(
                    $item['item_id'],
                    $warehouse,
                    'Delivery',
                    $id,
                    'out',
                    $item['quantity'],
                    $newQty,
                    'Delivery Order ' . $delivery['delivery_number']
                );
            }

            $this->deliveries->update($id, [
                'status'      => DeliveryModel::STATUS_APPROVED,
                'approved_by' => $this->session->get('user')['id'] ?? null,
                'approved_at' => date('Y-m-d H:i:s'),
            ]);

            $this->salesOrders->update($delivery['sales_order_id'], [
                'status' => SalesOrderModel::STATUS_COMPLETED,
            ]);

            $db->transComplete();
        } catch (Throwable $e) {
            $db->transRollback();

            return redirect()->back()->with('error', 'Gagal menyetujui DO: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Delivery Order disetujui dan stok telah dikurangi.');
    }

    public function reject(int $id)
    {
        $delivery = $this->deliveries->find($id);

        if (! $delivery) {
            return redirect()->back()->with('error', 'Delivery Order tidak ditemukan.');
        }

        if ($delivery['status'] !== DeliveryModel::STATUS_PENDING) {
            return redirect()->back()->with('error', 'Delivery Order tidak dalam status menunggu persetujuan.');
        }

        $this->deliveries->update($id, [
            'status'      => DeliveryModel::STATUS_REJECTED,
            'approved_by' => $this->session->get('user')['id'] ?? null,
            'approved_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Delivery Order telah ditolak.');
    }
}
