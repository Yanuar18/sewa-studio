<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table            = 'transaksi';
    protected $primaryKey       = 'id';
     protected $useAutoIncrement = false;
    protected $useSoftDeletes   = true;
    protected $allowedFields    = ['pemesanan_id', 'tgl_bayar', 'total_harga', 'bukti_pembayaran'];
    protected $useTimestamps = true;
    
}
