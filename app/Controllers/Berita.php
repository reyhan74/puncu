<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\PostModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Berita extends BaseController
{
    public function index()
    {
        $categorySlug = trim((string) ($this->request->getGet('kategori') ?? ''));
        $search       = trim((string) ($this->request->getGet('q') ?? ''));
        $postModel    = model(PostModel::class);

        $result = $postModel->getPublished(6, $categorySlug !== '' ? $categorySlug : null, $search);

        return view('pages/berita/index', [
            'active'     => 'berita',
            'title'      => 'Berita & Informasi | Kecamatan Puncu',
            'metaDescription' => 'Kabar terbaru, informasi kegiatan, inovasi warga, dan potensi Kecamatan Puncu, Kabupaten Kediri.',
            'posts'      => $result['items'],
            'pagination' => $result['pagination'],
            'categories' => model(CategoryModel::class)->orderBy('nama', 'ASC')->findAll(),
            'currentCategory' => $categorySlug,
            'search'     => $search,
        ]);
    }

    public function show(string $slug)
    {
        $postModel = model(PostModel::class);
        $post      = $postModel->findBySlug($slug);

        if ($post === null) {
            throw PageNotFoundException::forPageNotFound('Berita tidak ditemukan.');
        }

        $postModel->incrementViews((int) $post['id']);
        $post['views'] = (int) $post['views'] + 1;

        return view('pages/berita/show', [
            'active'     => 'berita',
            'title'      => $post['title'] . ' | Kecamatan Puncu',
            'metaDescription' => excerpt_text($post['excerpt'] ?: $post['content'], 150),
            'ogImage'    => portal_media($post['image'] ?? null),
            'ogType'     => 'article',
            'post'       => $post,
            'related'    => $postModel->getRelated(
                (int) $post['id'],
                $post['category_id'] !== null ? (int) $post['category_id'] : null,
                3
            ),
        ]);
    }
}
