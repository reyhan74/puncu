<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;
use App\Models\GalleryItemModel;
use App\Models\KopiVariantModel;
use App\Models\PostModel;
use App\Models\UmkmModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $postModel = model(PostModel::class);
        $msgModel  = model(ContactMessageModel::class);

        $recentPosts = array_slice($postModel->getAdminList(), 0, 5);
        $recentMessages = $msgModel->orderBy('created_at', 'DESC')->findAll(6);

        return view('admin/dashboard', [
            'title' => 'Dashboard',
            'counts' => [
                'posts'     => $postModel->countAllResults(),
                'published' => $postModel->where('status', 'published')->countAllResults(),
                'draft'     => $postModel->where('status', 'draft')->countAllResults(),
                'umkm'      => model(UmkmModel::class)->countAllResults(),
                'kopi'      => model(KopiVariantModel::class)->countAllResults(),
                'gallery'   => model(GalleryItemModel::class)->countAllResults(),
                'unread'    => $msgModel->where('is_read', 0)->countAllResults(),
                'messages'  => $msgModel->countAllResults(),
            ],
            'recentPosts'    => $recentPosts,
            'recentMessages' => $recentMessages,
        ]);
    }
}
