<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\KategoriModel;

class ProdukController extends BaseController {

    public function index() {
        $produkModel = new ProdukModel();
        $perPage = 10; // ganti sesuai kebutuhan

        $keyword = $this->request->getGet('keyword');

        $builder = $produkModel->select('produk.*, kategori.nama_kategori')
                                ->join('kategori', 'kategori.id = produk.kategori_id', 'left')
                                ->orderBy('produk.id', 'DESC');

        if (!empty($keyword)) {
            $builder->like('produk.nama_produk', $keyword);
        }

        $data['produk']  = $builder->paginate($perPage);
        $data['pager']   = $produkModel->pager;
        $data['keyword'] = $keyword;

        // Hitung ringkasan dari SELURUH data (bukan cuma halaman yang tampil)
        $semuaProduk = $produkModel->findAll();
        $data['totalProduk']    = count($semuaProduk);
        $data['stokTipisCount'] = 0;
        $data['stokHabisCount'] = 0;
        foreach ($semuaProduk as $pp) {
            $s = (int) $pp['stok'];
            if ($s <= 0) $data['stokHabisCount']++;
            elseif ($s <= 5) $data['stokTipisCount']++;
        }

        return view('admin/produk/index', $data);
    }

    public function create() {
        $kategoriModel = new KategoriModel();
        $data['kategori'] = $kategoriModel->findAll();
        return view('admin/produk/create', $data);
    }

    public function store() {
        $produkModel = new ProdukModel();

        // Validasi khusus file gambar (opsional, boleh kosong)
        $validationRule = [
            'gambar' => [
                'label' => 'Gambar',
                'rules' => 'is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]|max_size[gambar,2048]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('gambar') ?: 'Gambar tidak valid.');
        }

        $namaGambar = null;
        $file = $this->request->getFile('gambar');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaGambar = $file->getRandomName();
            $file->move(FCPATH . 'uploads/produk', $namaGambar);
        }

        $produkModel->save([
            'kategori_id' => $this->request->getPost('kategori_id'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'gambar'      => $namaGambar,
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ]);

        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function delete($id) {
        $produkModel = new ProdukModel();

        // Hapus file gambar juga saat produk dihapus
        $produk = $produkModel->find($id);
        if (!empty($produk['gambar']) && file_exists(FCPATH . 'uploads/produk/' . $produk['gambar'])) {
            unlink(FCPATH . 'uploads/produk/' . $produk['gambar']);
        }

        $produkModel->delete($id);
        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil dihapus.');
    }

    public function edit($id) {
        $produkModel = new \App\Models\ProdukModel();
        $kategoriModel = new \App\Models\KategoriModel();

        $data['produk'] = $produkModel->find($id);
        $data['kategori'] = $kategoriModel->findAll();

        if (empty($data['produk'])) {
            return redirect()->to('/admin/produk')->with('error', 'Produk tidak ditemukan.');
        }

        return view('admin/produk/edit', $data);
    }

    public function update($id) {
        $produkModel = new \App\Models\ProdukModel();
        $produkLama = $produkModel->find($id);

        $validationRule = [
            'gambar' => [
                'label' => 'Gambar',
                'rules' => 'is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]|max_size[gambar,2048]',
            ],
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('gambar') ?: 'Gambar tidak valid.');
        }

        $dataUpdate = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'kategori_id' => $this->request->getPost('kategori_id'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus gambar lama kalau ada
            if (!empty($produkLama['gambar']) && file_exists(FCPATH . 'uploads/produk/' . $produkLama['gambar'])) {
                unlink(FCPATH . 'uploads/produk/' . $produkLama['gambar']);
            }
            $namaGambar = $file->getRandomName();
            $file->move(FCPATH . 'uploads/produk', $namaGambar);
            $dataUpdate['gambar'] = $namaGambar;
        }

        $produkModel->update($id, $dataUpdate);

        return redirect()->to('/admin/produk')->with('success', 'Produk berhasil diperbarui.');
    }

}