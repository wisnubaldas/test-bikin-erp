<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login()
    {
        if ($this->session->get('user')) {
            return redirect()->to(route_to('dashboard'));
        }

        return view('auth/login');
    }

    public function attempt(): RedirectResponse
    {
        $rules = [
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return $this->respondError('Username atau password tidak valid.');
        }

        $credentials = [
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
        ];
        $userModel = new UserModel();
        $user      = $userModel->withRoles()->findActiveByUsername($credentials['username']);
        if (! $user || ! password_verify($credentials['password'], $user['password_hash'])) {
            return $this->respondError('Username atau password salah.');
        }

        $userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        $this->session->set('user', [
            'id'         => $user['id'],
            'username'   => $user['username'],
            'full_name'  => $user['full_name'],
            'role_id'    => $user['role_id'],
            'role_name'  => $user['role_name'] ?? null,
            'role_slug'  => $user['role_slug'] ?? null,
            'email'      => $user['email'],
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'   => 'success',
                'message'  => 'Selamat datang kembali, ' . $user['full_name'] . '!',
                'redirect' => route_to('dashboard'),
            ]);
        }

        return redirect()->to(route_to('dashboard'))->with('success', 'Selamat datang kembali, ' . $user['full_name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        $this->session->remove('user');
        $this->session->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }

    private function respondError(string $message)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => $message,
            ]);
        }

        return redirect()->back()->withInput()->with('error', $message);
    }
}
