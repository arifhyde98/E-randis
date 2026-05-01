<?php

namespace App\Models;

use CodeIgniter\Model;

class KendaraanDinasModel extends Model
{
    protected $table = 'kendaraan_dinas';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nomor_polisi',
        'jenis',
        'merk',
        'tipe',
        'tahun',
        'warna',
        'nomor_rangka',
        'nomor_mesin',
        'kondisi',
        'status',
        'keterangan',
    ];
}
