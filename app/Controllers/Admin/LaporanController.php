<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class LaporanController extends BaseController {
    public function index() {
        $pesananModel = new PesananModel();
        $data['laporan'] = $pesananModel->select('pesanan.*, users.nama as nama_siswa')
                                         ->join('users', 'users.id = pesanan.user_id')
                                         ->where('status_pesanan', 'Selesai')
                                         ->findAll();
        return view('admin/laporan/index', $data);
    }

    public function cetak() {
        $pesananModel = new PesananModel();
        $data['laporan'] = $pesananModel->select('pesanan.*, users.nama as nama_siswa')
                                         ->join('users', 'users.id = pesanan.user_id')
                                         ->where('status_pesanan', 'Selesai')
                                         ->findAll();
        return view('admin/laporan/cetak', $data);
    }
}