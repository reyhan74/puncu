<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Account extends BaseController
{
    public function index()
    {
        return view('admin/account', [
            'title' => 'Akun Administrator',
            'user'  => model(UserModel::class)->find((int) session()->get('admin_id')),
        ]);
    }

    public function save()
    {
        $rules = [
            'current_password' => ['label' => 'Kata Sandi Saat Ini', 'rules' => 'required'],
            'new_password'     => ['label' => 'Kata Sandi Baru', 'rules' => 'required|min_length[8]|max_length[72]'],
            'confirm_password' => ['label' => 'Konfirmasi Kata Sandi', 'rules' => 'required|matches[new_password]'],
            'name'             => ['label' => 'Nama', 'rules' => 'required|max_length[100]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(UserModel::class);
        $user  = $model->find((int) session()->get('admin_id'));
        if ($user === null) {
            return redirect()->to(site_url('admin/login'));
        }

        if (! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai.');
        }

        $model->update($user['id'], [
            'name'          => trim((string) $this->request->getPost('name')),
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);
        session()->set('admin_name', trim((string) $this->request->getPost('name')));

        return redirect()->to(site_url('admin/akun'))->with('success', 'Data akun berhasil diperbarui.');
    }
}
