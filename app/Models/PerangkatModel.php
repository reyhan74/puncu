<?php

namespace App\Models;

use CodeIgniter\Model;

class PerangkatModel extends Model
{
    protected $table         = 'perangkat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['jabatan', 'tugas', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
