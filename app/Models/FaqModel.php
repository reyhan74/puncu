<?php

namespace App\Models;

use CodeIgniter\Model;

class FaqModel extends Model
{
    protected $table         = 'faqs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pertanyaan', 'jawaban', 'urutan', 'aktif'];
    protected $useTimestamps = true;
}
