<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        if ($this->session->get('admin_logged_in')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $adminModel = new AdminModel();
        $admin = $adminModel
            ->groupStart()
            ->where('username', $username)
            ->orWhere('email', $username)
            ->groupEnd()
            ->first();

        if (! $admin || ! password_verify($password, $admin['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password tidak sesuai.');
        }

        if ((int) $admin['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun admin tidak aktif.');
        }

        $this->session->regenerate();
        $this->session->set([
            'admin_logged_in' => true,
            'admin_id' => $admin['id'],
            'admin_name' => $admin['name'],
            'admin_username' => $admin['username'],
            'admin_role' => $admin['role'],
        ]);

        $adminModel->update($admin['id'], [
            'last_login_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $admin['name'] . '.');
    }

    public function logout()
    {
        $this->session->destroy();

        return redirect()->to('/login')->with('success', 'Anda berhasil logout.');
    }
}
