<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class PesananController extends BaseController {
    public function index() {
        $pesananModel = new PesananModel();
        // Mengambil data pesanan digabung dengan data user/siswa
        $data['pesanan'] = $pesananModel->select('pesanan.*, users.nama as nama_siswa, users.id_siswa')
                                     ->join('users', 'users.id = pesanan.user_id', 'left')
                                     ->orderBy('pesanan.created_at', 'DESC')
                                     ->findAll();
                                     
        return view('admin/pesanan/index', $data);
    }

    public function updateStatus($id) {
        $pesananModel = new PesananModel();
        
        $status = $this->request->getPost('status_pesanan');
        $statusPembayaran = $this->request->getPost('status_pembayaran'); // Tangkap status pembayaran
        $alasan = $this->request->getPost('alasan_batal');

        $dataUpdate = [
            'status_pesanan' => $status,
            'status_pembayaran' => $statusPembayaran // Masukkan ke data update
        ];

        // Jika status dibatalkan, masukkan alasan pembatalannya
        if ($status == 'Dibatalkan') {
            $dataUpdate['alasan_batal'] = $alasan;
        } else {
            $dataUpdate['alasan_batal'] = null; // Reset jika status diubah selain dibatalkan
        }

        $pesananModel->update($id, $dataUpdate);
        return redirect()->to('/admin/pesanan')->with('success', 'Status pesanan dan pembayaran berhasil diperbarui.');
    }

    // Fungsi baru untuk menghapus pesanan yang sudah selesai atau dibatalkan
    public function delete($id) {
        $db = \Config\Database::connect();
        $pesananModel = new PesananModel();

        $pesanan = $pesananModel->find($id);
        if (!$pesanan) {
            return redirect()->to('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $db->transStart();
        try {
            // Hapus detail pesanan terlebih dahulu agar tidak terjadi foreign key constraint error
            $db->table('detail_pesanan')->where('pesanan_id', $id)->delete();
            
            // Hapus data pesanan utama
            $pesananModel->delete($id);

            $db->transComplete();
            return redirect()->to('/admin/pesanan')->with('success', 'Pesanan berhasil dihapus dari daftar.');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('/admin/pesanan')->with('error', 'Gagal menghapus pesanan: ' . $e->getMessage());
        }
    }

    // Menampilkan struk pesanan untuk dicetak
    public function struk($id) {
        $pesananModel = new PesananModel();
        $db = \Config\Database::connect();

        $pesanan = $pesananModel->select('pesanan.*, users.nama as nama_siswa')
                                 ->join('users', 'users.id = pesanan.user_id', 'left')
                                 ->where('pesanan.id', $id)
                                 ->first();

        if (!$pesanan) {
            return redirect()->to('/admin/pesanan')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = $db->table('detail_pesanan')
                    ->join('produk', 'produk.id = detail_pesanan.produk_id')
                    ->where('pesanan_id', $id)
                    ->get()->getResultArray();

        $data['pesanan'] = $pesanan;
        $data['items'] = $items;

        return view('admin/pesanan/struk', $data);
    }
}