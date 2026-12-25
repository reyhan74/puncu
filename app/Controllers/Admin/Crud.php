<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AdminResources;
use CodeIgniter\Exceptions\PageNotFoundException;

class Crud extends BaseController
{
    public function index(string $resource)
    {
        $cfg   = $this->cfg($resource);
        $model = model($cfg['model']);

        if ($resource === 'posts') {
            $rows = $model->getAdminList();
        } else {
            foreach ($cfg['order'] as [$column, $direction]) {
                $model->orderBy($column, $direction);
            }
            $rows = $model->findAll();
        }

        return view('admin/crud/index', [
            'title'    => $cfg['label'],
            'resource' => $resource,
            'cfg'      => $cfg,
            'rows'     => $rows,
        ]);
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);

        return view('admin/crud/form', [
            'title'    => 'Tambah ' . $cfg['singular'],
            'resource' => $resource,
            'cfg'      => $cfg,
            'item'     => [],
            'isEdit'   => false,
        ]);
    }

    public function store(string $resource)
    {
        $cfg    = $this->cfg($resource);
        $result = $this->persist($resource, $cfg, null);

        if ($result !== true) {
            return redirect()->back()->withInput()->with('errors', $result);
        }

        return redirect()->to(site_url('admin/' . $resource))->with('success', $cfg['singular'] . ' berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id)
    {
        $cfg  = $this->cfg($resource);
        $item = $this->findItem($cfg, $id);

        return view('admin/crud/form', [
            'title'    => 'Ubah ' . $cfg['singular'],
            'resource' => $resource,
            'cfg'      => $cfg,
            'item'     => $item,
            'isEdit'   => true,
        ]);
    }

    public function update(string $resource, int $id)
    {
        $cfg    = $this->cfg($resource);
        $item   = $this->findItem($cfg, $id);
        $result = $this->persist($resource, $cfg, $item);

        if ($result !== true) {
            return redirect()->back()->withInput()->with('errors', $result);
        }

        return redirect()->to(site_url('admin/' . $resource))->with('success', $cfg['singular'] . ' berhasil diperbarui.');
    }

    public function delete(string $resource, int $id)
    {
        $cfg  = $this->cfg($resource);
        $item = $this->findItem($cfg, $id);
        model($cfg['model'])->delete($id);

        return redirect()->to(site_url('admin/' . $resource))->with('success', $cfg['singular'] . ' berhasil dihapus.');
    }

    private function cfg(string $resource): array
    {
        try {
            return AdminResources::get($resource);
        } catch (\RuntimeException) {
            throw PageNotFoundException::forPageNotFound('Resource admin tidak ditemukan.');
        }
    }

    private function findItem(array $cfg, int $id): array
    {
        $item = model($cfg['model'])->find($id);
        if ($item === null) {
            throw PageNotFoundException::forPageNotFound('Data tidak ditemukan.');
        }

        return $item;
    }

    /**
     * @return true|array<string, string> true bila sukses, atau daftar error validasi
     */
    private function persist(string $resource, array $cfg, ?array $existing): true|array
    {
        $id   = (int) ($existing['id'] ?? 0);
        $data = [];

        foreach ($cfg['fields'] as $name => $field) {
            $type = $field['type'] ?? 'text';
            if ($type === 'image') {
                continue;
            }
            if ($type === 'checkbox') {
                $data[$name] = $this->request->getPost($name) ? 1 : 0;
                continue;
            }

            $raw = $this->request->getPost($name);
            $val = is_string($raw) ? trim($raw) : $raw;

            if ($type === 'number') {
                $val = ($val === '' || $val === null) ? (int) ($field['default'] ?? 0) : (int) $val;
            } elseif ($type === 'datetime-local') {
                $val = ($val === '' || $val === null) ? null : date('Y-m-d H:i:s', strtotime((string) $val));
            } elseif ($name === 'category_id') {
                $val = ($val === '' || $val === null) ? null : (int) $val;
            }

            $data[$name] = $val;
        }

        // Slug otomatis (posts, categories)
        if (isset($cfg['fields']['slug'])) {
            if (($data['slug'] ?? '') === '') {
                $source = (string) ($data['title'] ?? $data['nama'] ?? 'item');
                $base   = portal_slug($source);
                $slug   = $base;
                $n      = 1;
                while (model($cfg['model'])->where('slug', $slug)->where('id !=', $id)->countAllResults() > 0) {
                    $slug = $base . '-' . (++$n);
                }
                $data['slug'] = $slug;
            }
        }

        // Tanggal terbit default untuk berita yang diterbitkan
        if ($resource === 'posts' && empty($data['published_at']) && ($data['status'] ?? '') === 'published') {
            $data['published_at'] = date('Y-m-d H:i:s');
        }

        $rules  = [];
        $labels = [];
        foreach ($cfg['fields'] as $name => $field) {
            $type = $field['type'] ?? 'text';
            if ($type === 'image' || $type === 'checkbox') {
                continue;
            }
            if (! empty($field['rules'])) {
                $rules[$name] = str_replace('{id}', (string) $id, $field['rules']);
            }
            $labels[$name] = $field['label'] ?? $name;
        }

        $validation = \Config\Services::validation(null, false);
        $validation->setRules($rules, [], $labels);
        $errors = [];
        if (! $validation->run($data)) {
            $errors = $validation->getErrors();
        }

        $filesToMove = [];
        foreach ($cfg['fields'] as $name => $field) {
            if (($field['type'] ?? '') !== 'image') {
                continue;
            }

            $label  = $field['label'] ?? $name;
            $file   = $this->request->getFile($name);
            $hasNew = $file !== null && $file->isValid() && ! $file->hasMoved();

            if (! $hasNew) {
                if ($existing === null) {
                    if (! empty($field['required_create'])) {
                        $errors[$name] = $label . ' wajib diunggah.';
                    }
                    $data[$name] = null;
                } else {
                    $data[$name] = $existing[$name] ?? null;
                }
                continue;
            }

            if ($file->getSize() > 4 * 1024 * 1024) {
                $errors[$name] = $label . ' maksimal 4 MB.';
                continue;
            }
            $mime = $file->getMimeType();
            if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $errors[$name] = $label . ' harus berupa gambar JPG, PNG, atau WEBP.';
                continue;
            }

            $folder = 'uploads/' . ($field['folder'] ?? 'general');
            if (! is_dir(FCPATH . $folder)) {
                @mkdir(FCPATH . $folder, 0775, true);
            }
            $filename = $file->getRandomName();
            $filesToMove[] = [
                'file'  => $file,
                'dir'   => FCPATH . $folder,
                'name'  => $filename,
                'field' => $name,
                'path'  => $folder . '/' . $filename,
            ];
        }

        if ($errors !== []) {
            return $errors;
        }

        foreach ($filesToMove as $move) {
            $move['file']->move($move['dir'], $move['name']);
            $data[$move['field']] = $move['path'];
        }

        $model = model($cfg['model']);
        if ($existing === null) {
            $model->insert($data);
        } else {
            $model->update($id, $data);
        }

        return true;
    }
}
