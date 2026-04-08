<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\DetailPaketModel;
use CodeIgniter\RESTful\ResourceController;

class PaketController extends BaseController
{
    protected $detailPaketModel;

    public function __construct()
    {
        $this->detailPaketModel = new DetailPaketModel();
    }

    public function detail($paketId)
    {
        $data = $this->detailPaketModel
            ->where('paket_id', $paketId)
            ->where('deleted_at', null)
            ->findAll();

        return $this->response->setJSON($data);
    }
}