<?php

namespace App\Controllers;

use App\Models\ItemModel;
use App\Models\ItemStockModel;
use App\Models\WarehouseModel;

class ItemsController extends BaseController
{
    private ItemModel $items;
    private ItemStockModel $stocks;
    private WarehouseModel $warehouses;

    public function __construct()
    {
        $this->items      = new ItemModel();
        $this->stocks     = new ItemStockModel();
        $this->warehouses = new WarehouseModel();
    }

    public function index()
    {
        $items      = $this->items->withStocks()->orderBy('name')->findAll();
        $itemIds    = array_column($items, 'id');
        $stockIndex = [];

        if (! empty($itemIds)) {
            $stockRows = $this->stocks->whereIn('item_id', $itemIds)->findAll();
            foreach ($stockRows as $row) {
                $stockIndex[$row['item_id']][$row['warehouse_id']] = (float) $row['quantity'];
            }
        }

        return view('items/index', [
            'items'       => $items,
            'warehouses'  => $this->warehouses->orderBy('name')->findAll(),
            'stockIndex'  => $stockIndex,
            'user'        => $this->session->get('user'),
        ]);
    }

    public function show(int $id)
    {
        $item = $this->items->find($id);

        if (! $item) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Item tidak ditemukan.',
            ]);
        }

        $warehouses = $this->warehouses->findAll();
        $stockData  = [];

        foreach ($warehouses as $warehouse) {
            $stockData[] = [
                'warehouse_id'   => $warehouse['id'],
                'warehouse_name' => $warehouse['name'],
                'quantity'       => $this->stocks->getStock($id, (int) $warehouse['id']),
            ];
        }

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'item'   => $item,
                'stocks' => $stockData,
            ],
        ]);
    }

    public function store()
    {
        $rules = [
            'sku'                    => 'required|min_length[3]|max_length[50]|is_unique[items.sku]',
            'name'                   => 'required|min_length[3]|max_length[150]',
            'unit'                   => 'required|min_length[1]|max_length[20]',
            'minimum_stock'          => 'required|numeric',
            'default_purchase_price' => 'required|numeric',
            'default_sale_price'     => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return $this->respondValidationErrors();
        }

        $data = [
            'sku'                    => strtoupper($this->request->getPost('sku')),
            'name'                   => $this->request->getPost('name'),
            'description'            => $this->request->getPost('description'),
            'unit'                   => $this->request->getPost('unit'),
            'minimum_stock'          => (float) $this->request->getPost('minimum_stock'),
            'default_purchase_price' => (float) $this->request->getPost('default_purchase_price'),
            'default_sale_price'     => (float) $this->request->getPost('default_sale_price'),
        ];

        $itemId = $this->items->insert($data);

        $warehouses = $this->warehouses->findAll();
        foreach ($warehouses as $warehouse) {
            $this->stocks->insert([
                'item_id'      => $itemId,
                'warehouse_id' => $warehouse['id'],
                'quantity'     => (float) ($this->request->getPost('stock_' . $warehouse['id']) ?? 0),
            ]);
        }

        return $this->respondSuccess('Item berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $item = $this->items->find($id);

        if (! $item) {
            return $this->respondNotFound();
        }

        $rules = [
            'sku'                    => "required|min_length[3]|max_length[50]|is_unique[items.sku,id,{$id}]",
            'name'                   => 'required|min_length[3]|max_length[150]',
            'unit'                   => 'required|min_length[1]|max_length[20]',
            'minimum_stock'          => 'required|numeric',
            'default_purchase_price' => 'required|numeric',
            'default_sale_price'     => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return $this->respondValidationErrors();
        }

        $data = [
            'sku'                    => strtoupper($this->request->getPost('sku')),
            'name'                   => $this->request->getPost('name'),
            'description'            => $this->request->getPost('description'),
            'unit'                   => $this->request->getPost('unit'),
            'minimum_stock'          => (float) $this->request->getPost('minimum_stock'),
            'default_purchase_price' => (float) $this->request->getPost('default_purchase_price'),
            'default_sale_price'     => (float) $this->request->getPost('default_sale_price'),
        ];

        $this->items->update($id, $data);

        $warehouses = $this->warehouses->findAll();
        foreach ($warehouses as $warehouse) {
            $stockValue = (float) ($this->request->getPost('stock_' . $warehouse['id']) ?? 0);
            $existing   = $this->stocks->where([
                'item_id'      => $id,
                'warehouse_id' => $warehouse['id'],
            ])->first();

            if ($existing) {
                $this->stocks->update($existing['id'], ['quantity' => $stockValue]);
            } else {
                $this->stocks->insert([
                    'item_id'      => $id,
                    'warehouse_id' => $warehouse['id'],
                    'quantity'     => $stockValue,
                ]);
            }
        }

        return $this->respondSuccess('Item berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if (! $this->items->find($id)) {
            return $this->respondNotFound();
        }

        $this->items->delete($id);
        $this->stocks->where('item_id', $id)->delete();

        return $this->respondSuccess('Item berhasil dihapus.');
    }

    private function respondSuccess(string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success', 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    private function respondValidationErrors()
    {
        $errors = $this->validator->getErrors();

        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'errors' => $errors,
            ]);
        }

        return redirect()->back()->withInput()->with('errors', $errors);
    }

    private function respondNotFound()
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Data tidak ditemukan.',
            ]);
        }

        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }
}
