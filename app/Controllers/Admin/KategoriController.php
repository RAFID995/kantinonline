<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;

class KategoriController extends BaseController {
   public function index() {
    $kategoriModel = new KategoriModel();
    $data['kategori'] = $kategoriModel->orderBy('id', 'DESC') // <-- Tambahkan baris ini
                                      ->findAll();
                                      
    return view('admin/kategori/index', $data);
}

    public function store() {
        $model = new KategoriModel();
        $model->save(['nama_kategori' => $this->request->getPost('nama_kategori')]);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function delete($id) {
        $model = new KategoriModel();
        $model->delete($id);
        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
    }
}