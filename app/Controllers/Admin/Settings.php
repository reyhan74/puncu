<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Settings extends BaseController
{
    private array $keys = [
        'site_name', 'site_tagline', 'site_description', 'hero_badge',
        'address', 'phone', 'whatsapp', 'email', 'hours', 'map_query',
        'stat_jarak_kelud', 'stat_rw', 'stat_rt', 'stat_mdpl',
        'profil_sejarah_1', 'profil_sejarah_2',
        'batas_utara', 'batas_selatan', 'batas_timur', 'batas_barat',
    ];

    public function index()
    {
        return view('admin/settings', [
            'title'    => 'Pengaturan Situs',
            'settings' => portal_settings(true),
        ]);
    }

    public function save()
    {
        $rules = [
            'site_name'          => ['label' => 'Nama Situs', 'rules' => 'required|max_length[120]'],
            'site_tagline'       => ['label' => 'Tagline', 'rules' => 'permit_empty|max_length[160]'],
            'email'              => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[150]'],
            'phone'              => ['label' => 'Telepon', 'rules' => 'permit_empty|max_length[40]'],
            'whatsapp'           => ['label' => 'Nomor WhatsApp', 'rules' => 'permit_empty|max_length[25]'],
            'hours'              => ['label' => 'Jam Layanan', 'rules' => 'permit_empty|max_length[120]'],
            'stat_jarak_kelud'   => ['label' => 'Jarak ke Kelud', 'rules' => 'permit_empty|is_natural_no_zero'],
            'stat_rw'            => ['label' => 'Jumlah RW', 'rules' => 'permit_empty|is_natural_no_zero'],
            'stat_rt'            => ['label' => 'Jumlah RT', 'rules' => 'permit_empty|is_natural_no_zero'],
            'stat_mdpl'          => ['label' => 'Mdpl', 'rules' => 'permit_empty|is_natural_no_zero'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = model(SettingModel::class);
        foreach ($this->keys as $key) {
            $value = $this->request->getPost($key);
            if ($value === null) {
                continue;
            }
            $model->setValue($key, trim((string) $value));
        }

        return redirect()->to(site_url('admin/pengaturan'))->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
