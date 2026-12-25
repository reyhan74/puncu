<?php

namespace App\Libraries;

use App\Models\CategoryModel;
use App\Models\ChecklistItemModel;
use App\Models\FaqModel;
use App\Models\FasilitasModel;
use App\Models\GalleryItemModel;
use App\Models\KopiVariantModel;
use App\Models\LembagaModel;
use App\Models\PerangkatModel;
use App\Models\PostModel;
use App\Models\UmkmModel;
use App\Models\WisataPosModel;

/**
 * Definisi resource CRUD panel admin.
 */
class AdminResources
{
    /**
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        $categoryOptions = [];
        try {
            foreach (model(CategoryModel::class)->orderBy('nama', 'ASC')->findAll() as $cat) {
                $categoryOptions[(int) $cat['id']] = $cat['nama'];
            }
        } catch (\Throwable) {
            $categoryOptions = [];
        }

        $urutan = ['label' => 'Urutan', 'type' => 'number', 'rules' => 'permit_empty|is_natural', 'default' => 0];
        $aktif  = ['label' => 'Tampilkan di situs', 'type' => 'checkbox', 'default' => 1];
        $labelWarna = [
            'success'   => 'Hijau (success)',
            'primary'   => 'Biru (primary)',
            'info'      => 'Cyan (info)',
            'warning'   => 'Kuning (warning)',
            'danger'    => 'Merah (danger)',
            'secondary' => 'Abu (secondary)',
            'dark'      => 'Gelap (dark)',
        ];
        $imageRules = 'permit_empty|max_size[image,4096]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';

        $resources = [
            'posts' => [
                'label'    => 'Berita',
                'singular' => 'Berita',
                'icon'     => 'bi-newspaper',
                'model'    => PostModel::class,
                'group'    => 'Konten',
                'order'    => [['published_at', 'DESC'], ['id', 'DESC']],
                'listFields' => [
                    'image'        => 'Gambar',
                    'title'        => 'Judul',
                    'category_name' => 'Kategori',
                    'status'       => 'Status',
                    'published_at' => 'Tanggal Terbit',
                    'views'        => 'Dilihat',
                ],
                'fields' => [
                    'title' => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max_length[200]'],
                    'slug'  => ['label' => 'Slug URL', 'type' => 'text', 'rules' => 'required|max_length[180]|is_unique[posts.slug,id,{id}]', 'help' => 'Kosongkan agar otomatis dibuat dari judul.'],
                    'category_id' => ['label' => 'Kategori', 'type' => 'select', 'options' => $categoryOptions, 'rules' => 'permit_empty|is_natural_no_zero'],
                    'excerpt' => ['label' => 'Ringkasan', 'type' => 'textarea', 'rows' => 2, 'rules' => 'permit_empty|max_length[1000]', 'help' => 'Ditampilkan pada kartu berita.'],
                    'content' => ['label' => 'Isi Berita', 'type' => 'textarea', 'rows' => 12, 'rules' => 'required', 'help' => 'HTML dasar (p, strong, em, ul, ol, li, h2, h3, blockquote) diizinkan.'],
                    'image'   => ['label' => 'Gambar Utama', 'type' => 'image', 'folder' => 'posts', 'rules' => $imageRules, 'help' => 'JPG/PNG/WEBP maks. 4 MB.'],
                    'status'  => ['label' => 'Status', 'type' => 'select', 'options' => ['published' => 'Terbit', 'draft' => 'Draf'], 'rules' => 'required|in_list[published,draft]', 'default' => 'published'],
                    'published_at' => ['label' => 'Tanggal Terbit', 'type' => 'datetime-local', 'rules' => 'permit_empty|valid_date[Y-m-d H:i:s]'],
                ],
            ],
            'categories' => [
                'label'    => 'Kategori Berita',
                'singular' => 'Kategori',
                'icon'     => 'bi-tags',
                'model'    => CategoryModel::class,
                'group'    => 'Konten',
                'order'    => [['id', 'ASC']],
                'listFields' => ['nama' => 'Nama', 'slug' => 'Slug', 'warna' => 'Warna'],
                'fields' => [
                    'nama'  => ['label' => 'Nama Kategori', 'type' => 'text', 'rules' => 'required|max_length[100]'],
                    'slug'  => ['label' => 'Slug URL', 'type' => 'text', 'rules' => 'required|max_length[120]|is_unique[categories.slug,id,{id}]', 'help' => 'Kosongkan agar otomatis dibuat dari nama.'],
                    'warna' => ['label' => 'Warna Badge', 'type' => 'select', 'options' => $labelWarna, 'rules' => 'required|in_list[success,primary,info,warning,danger,secondary,dark]', 'default' => 'success'],
                ],
            ],
            'gallery' => [
                'label'    => 'Galeri',
                'singular' => 'Foto Galeri',
                'icon'     => 'bi-images',
                'model'    => GalleryItemModel::class,
                'group'    => 'Konten',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['image' => 'Gambar', 'judul' => 'Judul', 'kategori' => 'Kategori', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'judul'    => ['label' => 'Judul', 'type' => 'text', 'rules' => 'required|max_length[180]'],
                    'kategori' => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'required|max_length[80]', 'default' => 'Pemandangan'],
                    'caption'  => ['label' => 'Keterangan', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]'],
                    'image'    => ['label' => 'Gambar', 'type' => 'image', 'folder' => 'gallery', 'rules' => $imageRules, 'required_create' => true, 'help' => 'Wajib diunggah saat menambah foto. JPG/PNG/WEBP maks. 4 MB.'],
                    'urutan'   => $urutan,
                    'aktif'    => $aktif,
                ],
            ],
            'perangkat' => [
                'label'    => 'Perangkat Desa',
                'singular' => 'Perangkat',
                'icon'     => 'bi-person-badge',
                'model'    => PerangkatModel::class,
                'group'    => 'Profil',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['jabatan' => 'Jabatan', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'jabatan' => ['label' => 'Jabatan', 'type' => 'text', 'rules' => 'required|max_length[120]'],
                    'tugas'   => ['label' => 'Tugas', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required'],
                    'urutan'  => $urutan,
                    'aktif'   => $aktif,
                ],
            ],
            'lembaga' => [
                'label'    => 'Lembaga Desa',
                'singular' => 'Lembaga',
                'icon'     => 'bi-people',
                'model'    => LembagaModel::class,
                'group'    => 'Profil',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['nama' => 'Nama', 'icon' => 'Ikon', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'nama'      => ['label' => 'Nama Lembaga', 'type' => 'text', 'rules' => 'required|max_length[120]'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required'],
                    'icon'      => ['label' => 'Ikon Bootstrap', 'type' => 'text', 'default' => 'bi-people-fill', 'rules' => 'required|max_length[80]', 'help' => 'Contoh: bi-people-fill, bi-stars, bi-shield-fill-exclamation.'],
                    'urutan'    => $urutan,
                    'aktif'     => $aktif,
                ],
            ],
            'wisata_pos' => [
                'label'    => 'Rute Wisata',
                'singular' => 'Pos Rute',
                'icon'     => 'bi-signpost-split',
                'model'    => WisataPosModel::class,
                'group'    => 'Potensi',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['nama' => 'Nama Pos', 'tipe' => 'Tipe', 'estimasi' => 'Estimasi', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'nama'      => ['label' => 'Nama Pos', 'type' => 'text', 'rules' => 'required|max_length[150]'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required'],
                    'estimasi'  => ['label' => 'Estimasi Waktu', 'type' => 'text', 'rules' => 'permit_empty|max_length[80]', 'help' => 'Contoh: ± 45–60 mnt'],
                    'tipe'      => ['label' => 'Tipe', 'type' => 'select', 'options' => ['start' => 'Start', 'pos' => 'Pos', 'finish' => 'Finish'], 'rules' => 'required|in_list[start,pos,finish]', 'default' => 'pos'],
                    'urutan'    => $urutan,
                    'aktif'     => $aktif,
                ],
            ],
            'checklist' => [
                'label'    => 'Checklist Pendaki',
                'singular' => 'Item Checklist',
                'icon'     => 'bi-check2-square',
                'model'    => ChecklistItemModel::class,
                'group'    => 'Potensi',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['label' => 'Item', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'label'  => ['label' => 'Nama Item', 'type' => 'text', 'rules' => 'required|max_length[180]'],
                    'urutan' => $urutan,
                    'aktif'  => $aktif,
                ],
            ],
            'kopi' => [
                'label'    => 'Varian Kopi',
                'singular' => 'Varian Kopi',
                'icon'     => 'bi-cup-hot',
                'model'    => KopiVariantModel::class,
                'group'    => 'Potensi',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['image' => 'Gambar', 'nama' => 'Nama', 'olahan' => 'Olahan', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'nama'      => ['label' => 'Nama Varian', 'type' => 'text', 'rules' => 'required|max_length[150]'],
                    'olahan'    => ['label' => 'Jenis Olahan', 'type' => 'text', 'rules' => 'permit_empty|max_length[120]'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required'],
                    'image'     => ['label' => 'Gambar', 'type' => 'image', 'folder' => 'kopi', 'rules' => $imageRules],
                    'urutan'    => $urutan,
                    'aktif'     => $aktif,
                ],
            ],
            'umkm' => [
                'label'    => 'UMKM',
                'singular' => 'UMKM',
                'icon'     => 'bi-shop',
                'model'    => UmkmModel::class,
                'group'    => 'Potensi',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['image' => 'Gambar', 'nama' => 'Nama', 'kategori' => 'Kategori', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'nama'      => ['label' => 'Nama Usaha', 'type' => 'text', 'rules' => 'required|max_length[150]'],
                    'kategori'  => ['label' => 'Kategori', 'type' => 'text', 'rules' => 'permit_empty|max_length[100]'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required'],
                    'image'     => ['label' => 'Gambar', 'type' => 'image', 'folder' => 'umkm', 'rules' => $imageRules],
                    'kontak'    => ['label' => 'Kontak / WhatsApp', 'type' => 'text', 'rules' => 'permit_empty|max_length[40]', 'help' => 'Nomor WA, contoh 08123456789.'],
                    'alamat'    => ['label' => 'Alamat', 'type' => 'text', 'rules' => 'permit_empty|max_length[255]'],
                    'urutan'    => $urutan,
                    'aktif'     => $aktif,
                ],
            ],
            'fasilitas' => [
                'label'    => 'Fasilitas',
                'singular' => 'Fasilitas',
                'icon'     => 'bi-building',
                'model'    => FasilitasModel::class,
                'group'    => 'Potensi',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['nama' => 'Nama', 'icon' => 'Ikon', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'nama'      => ['label' => 'Nama Fasilitas', 'type' => 'text', 'rules' => 'required|max_length[150]'],
                    'deskripsi' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 3, 'rules' => 'required'],
                    'icon'      => ['label' => 'Ikon Bootstrap', 'type' => 'text', 'default' => 'bi-building', 'rules' => 'required|max_length[80]'],
                    'urutan'    => $urutan,
                    'aktif'     => $aktif,
                ],
            ],
            'faq' => [
                'label'    => 'FAQ',
                'singular' => 'FAQ',
                'icon'     => 'bi-question-circle',
                'model'    => FaqModel::class,
                'group'    => 'Konten',
                'order'    => [['urutan', 'ASC'], ['id', 'ASC']],
                'listFields' => ['pertanyaan' => 'Pertanyaan', 'urutan' => 'Urutan', 'aktif' => 'Aktif'],
                'fields' => [
                    'pertanyaan' => ['label' => 'Pertanyaan', 'type' => 'textarea', 'rows' => 2, 'rules' => 'required'],
                    'jawaban'    => ['label' => 'Jawaban', 'type' => 'textarea', 'rows' => 4, 'rules' => 'required'],
                    'urutan'     => $urutan,
                    'aktif'      => $aktif,
                ],
            ],
        ];

        return $resources;
    }

    /**
     * @return array<string, mixed>
     */
    public static function get(string $resource): array
    {
        $all = self::all();
        if (! isset($all[$resource])) {
            throw new \RuntimeException('Resource admin tidak dikenal: ' . $resource);
        }

        return $all[$resource];
    }
}
