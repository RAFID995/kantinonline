<?php namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\KategoriModel;
use App\Libraries\KantinLib;

class DashboardController extends BaseController
{
    public function index()
    {
        $produkModel = new ProdukModel();
        $kategoriModel = new KategoriModel();

        // Ambil input pencarian dan kategori dari URL (GET)
        $keyword = $this->request->getGet('keyword');
        $kategori_id = $this->request->getGet('kategori');

        // Query dasar produk (di-join dengan kategori untuk nama kategorinya)
        $builder = $produkModel->select('produk.*, kategori.nama_kategori')
                               ->join('kategori', 'kategori.id = produk.kategori_id', 'left');

        // Jika ada pencarian nama produk
        if (!empty($keyword)) {
            $builder->like('nama_produk', $keyword);
        }

        // Jika ada filter kategori yang dipilih
        if (!empty($kategori_id)) {
            $builder->where('produk.kategori_id', $kategori_id);
        }

        // Cek status kantin menggunakan KantinLib
        $statusKantin = KantinLib::cekStatusKantin(); // Mengembalikan true (buka) atau false (tutup)

        $data['produk'] = $builder->findAll();
        $data['kategori'] = $kategoriModel->findAll();
        $data['keyword'] = $keyword;
        $data['selected_kategori'] = $kategori_id;
        $data['status_kantin'] = $statusKantin ? 'buka' : 'tutup';

        return view('siswa/dashboard', $data);
    }
}