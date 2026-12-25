<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;
use App\Models\FaqModel;

class Kontak extends BaseController
{
    public function index()
    {
        return view('pages/kontak', [
            'active' => 'kontak',
            'title'  => 'Kontak & Peta | Kecamatan Puncu',
            'metaDescription' => 'Hubungi Kecamatan Puncu: alamat, jam layanan, WhatsApp, peta lokasi, dan pertanyaan umum seputar Jalur Laharpang, kopi lokal, serta UMKM.',
            'faqs'   => model(FaqModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
        ]);
    }

    public function submit()
    {
        // Honeypot: field tersembunyi ini hanya diisi bot.
        if (trim((string) $this->request->getPost('website')) !== '') {
            return redirect()->to(site_url('kontak') . '#form-kontak')->with('success', 'Terima kasih! Pesan Anda telah kami terima.');
        }

        $rules = [
            'nama'    => [
                'label' => 'Nama Lengkap',
                'rules' => 'required|min_length[2]|max_length[100]',
            ],
            'email'   => [
                'label' => 'Email',
                'rules' => 'required|valid_email|max_length[150]',
            ],
            'telepon' => [
                'label' => 'Telepon / WhatsApp',
                'rules' => 'permit_empty|max_length[30]',
            ],
            'topik'   => [
                'label' => 'Topik',
                'rules' => 'required|max_length[150]',
            ],
            'pesan'   => [
                'label' => 'Pesan',
                'rules' => 'required|min_length[10]|max_length[2000]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $last = (int) (session()->get('last_contact_at') ?? 0);
        if ($last > 0 && (time() - $last) < 20) {
            return redirect()->back()->withInput()->with('error', 'Pesan baru saja terkirim. Mohon tunggu beberapa detik sebelum mengirim lagi.');
        }

        model(ContactMessageModel::class)->insert([
            'nama'       => trim((string) $this->request->getPost('nama')),
            'email'      => trim((string) $this->request->getPost('email')),
            'telepon'    => trim((string) $this->request->getPost('telepon')),
            'topik'      => trim((string) $this->request->getPost('topik')),
            'pesan'      => trim((string) $this->request->getPost('pesan')),
            'ip_address' => $this->request->getIPAddress(),
            'is_read'    => 0,
        ]);

        session()->set('last_contact_at', time());

        return redirect()->to(site_url('kontak') . '#form-kontak')->with('success', 'Terima kasih! Pesan Anda telah tersimpan dan akan segera ditindaklanjuti.');
    }
}
