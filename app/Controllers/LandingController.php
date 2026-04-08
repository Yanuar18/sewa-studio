<?php

namespace App\Controllers;

use App\Controllers\BaseController; 
use App\Models\UlasanModel;
use App\Models\PaketModel;

class LandingController extends BaseController
{
    protected $ulasanModel;
    protected $paketModel;

    public function __construct()
    {
        $this->ulasanModel = new UlasanModel();
        $this->paketModel = new PaketModel();
    }
    public function index()
    {
        // Untuk halaman utama
        $data['paket'] = $this->paketModel->findAll();
        
        $data['ulasan'] = $this->ulasanModel
            ->select('ulasan.*, users.username')
            ->join('users', 'users.id = ulasan.user_id')
            ->orderBy('ulasan.created_at', 'DESC')
            ->limit(10)
            ->findAll();
        
        return view('landing', $data);
    }
}