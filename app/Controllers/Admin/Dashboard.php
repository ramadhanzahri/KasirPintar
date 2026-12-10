<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\MenuModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $pesananModel = new PesananModel();
        $menuModel    = new MenuModel();
        
        $hari_ini = date('Y-m-d');
        
        $total_pesanan = $pesananModel->where('DATE(created_at)', $hari_ini)->countAllResults();
        
        $pendapatan_row = $pesananModel->selectSum('total_harga')
                                       ->where('DATE(created_at)', $hari_ini)
                                        ->where('status_pembayaran', 'selesai')
                                       ->first();
        $pendapatan = $pendapatan_row['total_harga'] ?? 0;
        
        $total_pending = $pesananModel->where('status_pembayaran', 'pending')->countAllResults();
        
        $total_menu = $menuModel->where('is_active', 1)->countAllResults();
        
        $db = \Config\Database::connect();
        $pesanan_terbaru = $db->table('tb_pesanan') 
                              ->orderBy('tb_pesanan.created_at', 'DESC') 
                              ->limit(5)
                              ->get()
                              ->getResultArray();

        $data = [
            'title'           => 'Dashboard Admin',
            'total_pesanan'   => $total_pesanan,
            'pendapatan'      => $pendapatan,
            'total_menu'      => $total_menu,
            'total_pending'   => $total_pending,
            'pesanan_terbaru' => $pesanan_terbaru
        ];
        
        return view('admin/dashboard', $data);
    }
}