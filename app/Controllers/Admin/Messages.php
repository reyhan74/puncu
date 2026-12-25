<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Messages extends BaseController
{
    public function index()
    {
        return view('admin/messages/index', [
            'title'    => 'Pesan Masuk',
            'messages' => model(ContactMessageModel::class)->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function show(int $id)
    {
        $model = model(ContactMessageModel::class);
        $message = $model->find($id);
        if ($message === null) {
            throw PageNotFoundException::forPageNotFound('Pesan tidak ditemukan.');
        }

        if (! (int) $message['is_read']) {
            $model->update($id, ['is_read' => 1]);
            $message['is_read'] = 1;
        }

        return view('admin/messages/show', [
            'title'   => 'Detail Pesan',
            'message' => $message,
        ]);
    }

    public function markUnread(int $id)
    {
        $model = model(ContactMessageModel::class);
        if ($model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound('Pesan tidak ditemukan.');
        }
        $model->update($id, ['is_read' => 0]);

        return redirect()->to(site_url('admin/pesan'))->with('success', 'Pesan ditandai belum dibaca.');
    }

    public function delete(int $id)
    {
        $model = model(ContactMessageModel::class);
        if ($model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound('Pesan tidak ditemukan.');
        }
        $model->delete($id);

        return redirect()->to(site_url('admin/pesan'))->with('success', 'Pesan berhasil dihapus.');
    }
}
