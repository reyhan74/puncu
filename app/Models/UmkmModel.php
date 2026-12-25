<?php

namespace App\Models;

use CodeIgniter\Model;

class UmkmModel extends Model
{
    protected $table         = 'umkm';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'kategori', 'deskripsi', 'image', 'kontak', 'alamat', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
