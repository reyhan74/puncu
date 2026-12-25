<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        if (session()->get('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/auth/login', ['title' => 'Masuk Panel Admin']);
    }

    public function login()
    {
        $rules = [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email'],
            'password' => ['label' => 'Kata Sandi', 'rules' => 'required|min_length[6]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $lockUntil = (int) (session()->get('login_lock_until') ?? 0);
        if ($lockUntil > time()) {
            $wait = $lockUntil - time();

            return redirect()->to(site_url('admin/login'))->withInput()->with('error', "Terlalu banyak percobaan masuk. Coba lagi dalam {$wait} detik.");
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $userModel = model(UserModel::class);
        $user      = $userModel->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            $attempts = (int) (session()->get('login_attempts') ?? 0) + 1;
            if ($attempts >= 5) {
                session()->set('login_lock_until', time() + 60);
                session()->set('login_attempts', 0);
            } else {
                session()->set('login_attempts', $attempts);
            }

            return redirect()->to(site_url('admin/login'))->withInput()->with('error', 'Email atau kata sandi salah.');
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $userModel->update($user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        session()->regenerate(true);
        session()->remove(['login_attempts', 'login_lock_until']);
        session()->set([
            'admin_id'    => (int) $user['id'],
            'admin_name'  => $user['name'],
            'admin_email' => $user['email'],
        ]);

        $userModel->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        return redirect()->to(site_url('admin'))->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('admin/login'))->with('success', 'Anda telah keluar dari panel admin.');
    }
}
