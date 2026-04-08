<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPemesananModel extends Model
{
    protected $table            = 'detail_pemesanan';
    protected $primaryKey       = 'id';
    protected $useSoftDeletes   = true;

    protected $allowedFields    = ['pemesanan_id', 'detail_paket_id', 'jam_id', 'tgl_pemotretan', 'status_proses', 'harga_bayar'];

    protected $useTimestamps = true;
    
}
