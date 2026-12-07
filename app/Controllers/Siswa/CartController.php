<?php namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\ProdukModel;

class CartController extends BaseController {
    public function index() {
        $data['cart'] = session()->get('cart') ?? [];
        return view('siswa/cart', $data);
    }

    public function add() {
        $produkId = $this->request->getPost('produk_id');
        $jumlah = (int)$this->request->getPost('jumlah') ?? 1;

        $produkModel = new ProdukModel();
        $produk = $produkModel->find($produkId);

        if (!$produk) return redirect()->back()->with('error', 'Produk tidak ditemukan.');

        $cart = session()->get('cart') ?? [];
        if (isset($cart[$produkId])) {
            $cart[$produkId]['jumlah'] += $jumlah;
        } else {
            $cart[$produkId] = [
                'id' => $produk['id'],
                'nama_produk' => $produk['nama_produk'],
                'harga' => $produk['harga'],
                'jumlah' => $jumlah
            ];
        }

        session()->set('cart', $cart);
        return redirect()->to('/siswa/cart')->with('success', 'Produk masuk keranjang.');
    }

    public function remove($id) {
        $cart = session()->get('cart');
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->set('cart', $cart);
        }
        return redirect()->to('/siswa/cart');
    }
}