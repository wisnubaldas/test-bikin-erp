<?php

namespace App\Controllers;

use App\Models\WarehouseModel;
use CodeIgniter\HTTP\RedirectResponse;

class WarehousesController extends BaseController
{
    private WarehouseModel $warehouses;

    public function __construct()
    {
        $this->warehouses = new WarehouseModel();
    }

    public function index()
    {
        $data = [
            'warehouses' => $this->warehouses->orderBy('name', 'ASC')->findAll(),
            'user'       => $this->session->get('user'),
        ];

        return view('warehouses/index', $data);
    }

    public function store()
    {
        $rules = [
            'code' => 'required|min_length[2]|max_length[20]|is_unique[warehouses.code]',
            'name' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondValidationErrors();
        }

        $data = [
            'code'        => strtoupper($this->request->getPost('code')),
            'name'        => $this->request->getPost('name'),
            'address'     => $this->request->getPost('address'),
            'description' => $this->request->getPost('description'),
            'is_default'  => (int) $this->request->getPost('is_default'),
        ];

        if ($data['is_default'] === 1) {
            $this->warehouses->builder()->set('is_default', 0)->update();
        }

        $this->warehouses->insert($data);

        return $this->respondSuccess('Gudang berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        $warehouse = $this->warehouses->find($id);

        if (! $warehouse) {
            return $this->respondNotFound();
        }

        $rules = [
            'code' => "required|min_length[2]|max_length[20]|is_unique[warehouses.code,id,{$id}]",
            'name' => 'required|min_length[3]|max_length[100]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondValidationErrors();
        }

        $data = [
            'code'        => strtoupper($this->request->getPost('code')),
            'name'        => $this->request->getPost('name'),
            'address'     => $this->request->getPost('address'),
            'description' => $this->request->getPost('description'),
            'is_default'  => (int) $this->request->getPost('is_default'),
        ];

        if ($data['is_default'] === 1) {
            $this->warehouses->builder()->set('is_default', 0)->update();
        }

        $this->warehouses->update($id, $data);

        return $this->respondSuccess('Gudang berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $warehouse = $this->warehouses->find($id);

        if (! $warehouse) {
            return $this->respondNotFound();
        }

        if ((int) $warehouse['is_default'] === 1) {
            return $this->respondError('Gudang default tidak dapat dihapus.');
        }

        $this->warehouses->delete($id);

        return $this->respondSuccess('Gudang berhasil dihapus.');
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
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }

        return redirect()->back()->with('error', 'Data tidak ditemukan.');
    }

    private function respondError(string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => $message]);
        }

        return redirect()->back()->with('error', $message);
    }
}
