<?php

namespace App\Models;

use CodeIgniter\Model;

class KopiVariantModel extends Model
{
    protected $table         = 'kopi_variants';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'olahan', 'deskripsi', 'image', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
