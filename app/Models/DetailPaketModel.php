<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPaketModel extends Model
{
    protected $table            = 'detail_paket';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['paket_id', 'tipe_paket', 'harga', 'deskripsi', 'foto'];
    protected $useTimestamps = true;
}
