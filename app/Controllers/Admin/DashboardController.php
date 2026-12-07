<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class DashboardController extends BaseController {
    public function index() {
        $pesananModel = new PesananModel();
        $produkModel = new ProdukModel();
        $userModel = new UserModel();

        $data = [
            'total_pesanan' => $pesananModel->countAllResults(),
            'pesanan_menunggu' => $pesananModel->where('status_pesanan', 'Menunggu')->countAllResults(),
            'total_produk' => $produkModel->countAllResults(),
            'total_siswa' => $userModel->where('role', 'siswa')->countAllResults()
        ];

        return view('admin/dashboard', $data);
    }
}