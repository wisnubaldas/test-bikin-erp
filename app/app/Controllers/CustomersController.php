<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomersController extends BaseController
{
    private CustomerModel $customers;

    public function __construct()
    {
        $this->customers = new CustomerModel();
    }

    public function index()
    {
        return view('customers/index', [
            'customers' => $this->customers->orderBy('name')->findAll(),
            'user'      => $this->session->get('user'),
        ]);
    }

    public function store()
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[150]',
            'email' => 'permit_empty|valid_email',
            'phone' => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondValidationErrors();
        }

        $this->customers->insert([
            'name'         => $this->request->getPost('name'),
            'contact_name' => $this->request->getPost('contact_name'),
            'email'        => $this->request->getPost('email'),
            'phone'        => $this->request->getPost('phone'),
            'address'      => $this->request->getPost('address'),
        ]);

        return $this->respondSuccess('Customer berhasil ditambahkan.');
    }

    public function update(int $id)
    {
        if (! $this->customers->find($id)) {
            return $this->respondNotFound();
        }

        $rules = [
            'name'  => 'required|min_length[3]|max_length[150]',
            'email' => 'permit_empty|valid_email',
            'phone' => 'permit_empty|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondValidationErrors();
        }

        $this->customers->update($id, [
            'name'         => $this->request->getPost('name'),
            'contact_name' => $this->request->getPost('contact_name'),
            'email'        => $this->request->getPost('email'),
            'phone'        => $this->request->getPost('phone'),
            'address'      => $this->request->getPost('address'),
        ]);

        return $this->respondSuccess('Customer berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if (! $this->customers->find($id)) {
            return $this->respondNotFound();
        }

        $this->customers->delete($id);

        return $this->respondSuccess('Customer berhasil dihapus.');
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
