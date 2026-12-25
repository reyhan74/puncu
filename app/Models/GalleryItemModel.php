<?php

namespace App\Models;

use CodeIgniter\Model;

class GalleryItemModel extends Model
{
    protected $table         = 'gallery_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['judul', 'image', 'caption', 'kategori', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
