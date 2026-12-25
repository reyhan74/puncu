<?php

namespace App\Controllers;

use App\Models\ChecklistItemModel;
use App\Models\GalleryItemModel;
use App\Models\KopiVariantModel;
use App\Models\LembagaModel;
use App\Models\PerangkatModel;
use App\Models\PostModel;
use App\Models\UmkmModel;
use App\Models\WisataPosModel;

class Home extends BaseController
{
    public function index()
    {
        $postModel    = model(PostModel::class);
        $kopiModel    = model(KopiVariantModel::class);
        $umkmModel    = model(UmkmModel::class);
        $wisataModel  = model(WisataPosModel::class);

        $kopiList = $kopiModel->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll();
        $umkmList = $umkmModel->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll();
        $posList  = $wisataModel->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll();

        $start  = null;
        $finish = null;
        foreach ($posList as $pos) {
            if ($start === null && $pos['tipe'] === 'start') {
                $start = $pos;
            }
            if ($pos['tipe'] === 'finish') {
                $finish = $pos;
            }
        }

        return view('pages/home', [
            'active'       => 'home',
            'title'        => 'Beranda | Portal Kecamatan Puncu',
            'latestPosts'  => $postModel->getLatest(3),
            'kopiFeatures' => array_slice($kopiList, 0, 1),
            'umkmFeatures' => array_slice($umkmList, 0, 1),
            'wisataStart'  => $start,
            'wisataFinish' => $finish,
        ]);
    }

    public function profil()
    {
        return view('pages/profil', [
            'active'    => 'profil',
            'title'     => 'Profil Wilayah | Kecamatan Puncu',
            'perangkat' => model(PerangkatModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
            'lembaga'   => model(LembagaModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
        ]);
    }

    public function wisata()
    {
        $items = model(GalleryItemModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll();

        $galleryCategories = [];
        foreach ($items as $item) {
            $cat = trim((string) ($item['kategori'] ?? ''));
            if ($cat !== '' && ! in_array($cat, $galleryCategories, true)) {
                $galleryCategories[] = $cat;
            }
        }

        return view('pages/wisata', [
            'active'            => 'wisata',
            'title'             => 'Jalur Laharpang | Kecamatan Puncu',
            'metaDescription'   => 'Informasi rute pendakian Gunung Kelud via Jalur Laharpang: pos, estimasi waktu, checklist perlengkapan, legenda, dan galeri.',
            'posList'           => model(WisataPosModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
            'checklistItems'    => model(ChecklistItemModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
            'galleryItems'      => $items,
            'galleryCategories' => $galleryCategories,
        ]);
    }

    public function kopi()
    {
        return view('pages/kopi', [
            'active'     => 'kopi',
            'title'      => 'Kopi Lokal | Kecamatan Puncu',
            'metaDescription' => 'Varian kopi lokal lereng Gunung Kelud dari petani Kecamatan Puncu: robusta, arabika, dan paket oleh-oleh khas.',
            'kopiList'   => model(KopiVariantModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
        ]);
    }

    public function umkm()
    {
        $umkmList = model(UmkmModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll();

        $umkmCategories = [];
        foreach ($umkmList as $row) {
            $cat = trim((string) ($row['kategori'] ?? ''));
            if ($cat !== '' && ! in_array($cat, $umkmCategories, true)) {
                $umkmCategories[] = $cat;
            }
        }

        return view('pages/umkm', [
            'active'         => 'umkm',
            'title'          => 'Layanan & UMKM | Kecamatan Puncu',
            'metaDescription' => 'Fasilitas layanan masyarakat dan daftar UMKM kreatif warga Kecamatan Puncu: anggrek, kerajinan rajut, dan lainnya.',
            'fasilitasList'  => model(\App\Models\FasilitasModel::class)->where('aktif', 1)->orderBy('urutan', 'ASC')->findAll(),
            'umkmList'       => $umkmList,
            'umkmCategories' => $umkmCategories,
        ]);
    }
}
