<?php namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\DetailPesananModel;
use App\Models\ProdukModel;

class PesananController extends BaseController {
    public function checkout() {
        if (!\App\Libraries\KantinLib::cekStatusKantin()) {
            return redirect()->back()->with('error', 'Mohon maaf, kantin sedang tutup.');
        }

        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $pesananModel = new PesananModel();

        $pesananAktif = $pesananModel->where('user_id', $userId)
                                     ->whereIn('status_pesanan', ['Menunggu', 'Diproses', 'Siap Diambil'])
                                     ->first();
        if ($pesananAktif) {
            return redirect()->back()->with('error', 'Anda masih memiliki pesanan aktif.');
        }

        $cart = session()->get('cart');
        if (empty($cart)) return redirect()->back()->with('error', 'Keranjang kosong.');

        $db->transStart();
        try {
            $today = date('Ymd');
            $count = $pesananModel->like('created_at', date('Y-m-d'), 'after')->countAllResults() + 1;
            $idPesanan = 'ORD-' . $today . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

            $totalHarga = 0;
            foreach ($cart as $item) {
                $totalHarga += $item['harga'] * $item['jumlah'];
            }

            $pesananModel->insert([
                'id_pesanan' => $idPesanan,
                'user_id' => $userId,
                'total_harga' => $totalHarga,
                'status_pesanan' => 'Menunggu',
                'status_pembayaran' => 'Belum Dibayar',
                'created_at' => date('Y-m-d H:i:s')
            ]);
            $pesananId = $pesananModel->getInsertID();

            $detailModel = new DetailPesananModel();
            $produkModel = new ProdukModel();

            foreach ($cart as $item) {
                $produk = $produkModel->find($item['id']);
                if ($produk['stok'] < $item['jumlah']) {
                    throw new \Exception('Stok ' . $produk['nama_produk'] . ' tidak cukup.');
                }
                $produkModel->update($item['id'], ['stok' => $produk['stok'] - $item['jumlah']]);

                $detailModel->insert([
                    'pesanan_id' => $pesananId,
                    'produk_id' => $item['id'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga']
                ]);
            }

            $db->transComplete();
            if ($db->transStatus() === FALSE) throw new \Exception('Transaksi gagal.');

            session()->remove('cart');
            return redirect()->to('/siswa/riwayat')->with('success', 'Checkout Berhasil! ID: ' . $idPesanan);

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function riwayat() {
        $pesananModel = new PesananModel();
        $data['pesanan'] = $pesananModel->where('user_id', session()->get('id'))
                                       ->orderBy('created_at', 'DESC')
                                       ->findAll();
        return view('siswa/riwayat', $data);
    }

    public function batal($id) {
        $pesananModel = new PesananModel();
        $pesanan = $pesananModel->find($id);

        if ($pesanan && $pesanan['status_pesanan'] === 'Menunggu' && $pesanan['user_id'] == session()->get('id')) {
            $pesananModel->update($id, [
                'status_pesanan' => 'Dibatalkan',
                'alasan_batal' => $this->request->getPost('alasan_batal') ?? 'Dibatalkan siswa'
            ]);
            return redirect()->to('/siswa/riwayat')->with('success', 'Pesanan dibatalkan.');
        }

        return redirect()->back()->with('error', 'Pesanan tidak dapat dibatalkan.');
    }

    // Menampilkan halaman edit pesanan (termasuk daftar semua produk untuk tambah menu)
    public function edit($id_pesanan)
    {
        $db = \Config\Database::connect();
        
        // Ambil data pesanan utama berdasarkan id primary key
        $pesanan = $db->table('pesanan')->where('id', $id_pesanan)->get()->getRowArray();
        
        // Validasi kepemilikan dan status pesanan
        if (!$pesanan || $pesanan['user_id'] != session()->get('id') || $pesanan['status_pesanan'] != 'Menunggu') {
            return redirect()->to('/siswa/riwayat')->with('error', 'Pesanan tidak dapat diedit.');
        }

        // Ambil detail item produk dalam pesanan tersebut
        $detail = $db->table('detail_pesanan')
                     ->select('detail_pesanan.*, produk.nama_produk, produk.harga')
                     ->join('produk', 'produk.id = detail_pesanan.produk_id')
                     ->where('pesanan_id', $id_pesanan)
                     ->get()->getResultArray();

        // Ambil semua produk untuk opsi tambah menu baru
        $semua_produk = $db->table('produk')->get()->getResultArray();

        $data['pesanan'] = $pesanan;
        $data['detail'] = $detail;
        $data['semua_produk'] = $semua_produk;

        return view('siswa/edit_pesanan', $data);
    }

    // Memproses perubahan pesanan (ubah jumlah item & tambah menu baru)
    public function update($id_pesanan)
    {
        $db = \Config\Database::connect();
        $jumlah_array = $this->request->getPost('jumlah'); // array berisi jumlah baru per item detail_id
        
        $tambah_produk_id = $this->request->getPost('tambah_produk_id');
        $tambah_jumlah = $this->request->getPost('tambah_jumlah');

        $db->transStart();
        try {
            // 1. Update atau hapus item lama
            if (!empty($jumlah_array)) {
                foreach ($jumlah_array as $detail_id => $qty) {
                    $qty = (int)$qty;
                    $item = $db->table('detail_pesanan')->where('id', $detail_id)->get()->getRowArray();
                    if (!$item) continue;

                    $produk = $db->table('produk')->where('id', $item['produk_id'])->get()->getRowArray();
                    $harga = $item['harga_satuan'] ?? $produk['harga'];

                    if ($qty > 0) {
                        $subtotal = $harga * $qty;
                        $updateData = ['jumlah' => $qty];
                        if ($db->fieldExists('subtotal', 'detail_pesanan')) {
                            $updateData['subtotal'] = $subtotal;
                        }
                        $db->table('detail_pesanan')->where('id', $detail_id)->update($updateData);
                    } else {
                        // Jika jumlah 0, hapus item dari detail pesanan
                        $db->table('detail_pesanan')->where('id', $detail_id)->delete();
                    }
                }
            }

            // 2. Tambah produk baru jika dipilih
            if (!empty($tambah_produk_id) && (int)$tambah_jumlah > 0) {
                $produkBaru = $db->table('produk')->where('id', $tambah_produk_id)->get()->getRowArray();
                if ($produkBaru) {
                    $existingItem = $db->table('detail_pesanan')
                                       ->where('pesanan_id', $id_pesanan)
                                       ->where('produk_id', $tambah_produk_id)
                                       ->get()->getRowArray();

                    if ($existingItem) {
                        // Jika produk sudah ada di pesanan, tambahkan kuantitasnya
                        $newQty = $existingItem['jumlah'] + (int)$tambah_jumlah;
                        $subtotal = $existingItem['harga_satuan'] * $newQty;
                        
                        $updateData = ['jumlah' => $newQty];
                        if ($db->fieldExists('subtotal', 'detail_pesanan')) {
                            $updateData['subtotal'] = $subtotal;
                        }
                        $db->table('detail_pesanan')->where('id', $existingItem['id'])->update($updateData);
                    } else {
                        // Jika belum ada, masukkan sebagai baris baru di detail_pesanan
                        $subtotal = $produkBaru['harga'] * (int)$tambah_jumlah;
                        $insertData = [
                            'pesanan_id' => $id_pesanan,
                            'produk_id' => $tambah_produk_id,
                            'jumlah' => (int)$tambah_jumlah,
                            'harga_satuan' => $produkBaru['harga']
                        ];
                        if ($db->fieldExists('subtotal', 'detail_pesanan')) {
                            $insertData['subtotal'] = $subtotal;
                        }
                        $db->table('detail_pesanan')->insert($insertData);
                    }
                }
            }

            // 3. Hitung ulang total harga keseluruhan pesanan
            $semuaDetail = $db->table('detail_pesanan')->where('pesanan_id', $id_pesanan)->get()->getResultArray();
            $total_baru = 0;
            foreach ($semuaDetail as $d) {
                $h = $d['harga_satuan'] ?? 0;
                $total_baru += ($h * $d['jumlah']);
            }

            // Update total harga baru ke tabel pesanan utama
            $db->table('pesanan')->where('id', $id_pesanan)->update([
                'total_harga' => $total_baru
            ]);

            $db->transComplete();
            return redirect()->to('/siswa/riwayat')->with('success', 'Pesanan berhasil diperbarui!');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal memperbarui pesanan: ' . $e->getMessage());
        }
    }
}