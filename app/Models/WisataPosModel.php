<?php

namespace App\Models;

use CodeIgniter\Model;

class WisataPosModel extends Model
{
    protected $table         = 'wisata_pos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'deskripsi', 'estimasi', 'tipe', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
