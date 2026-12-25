<?php

namespace App\Models;

use CodeIgniter\Model;

class LembagaModel extends Model
{
    protected $table         = 'lembaga';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'deskripsi', 'icon', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
