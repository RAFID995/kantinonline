<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfilController extends BaseController
{
    public function index()
    {
        $user_id = session()->get('id');
        $userModel = new UserModel();
        $data['user'] = $userModel->find($user_id);
        
        return view('siswa/profil', $data);
    }

    public function update()
    {
        $user_id = session()->get('id');
        $userModel = new UserModel();

        // Ambil data dari form
        $nama    = $this->request->getPost('nama');
        $telepon = $this->request->getPost('telepon');

        // Deteksi secara otomatis kolom mana yang ada di tabel user Anda
        $db = \Config\Database::connect();
        $fields = $db->getFieldNames('users'); // Sesuaikan nama tabel jika tabel Anda bukan 'users'

        $dataUpdate = [];

        // Cek dan pasangkan ke kolom database yang tersedia
        if (in_array('nama_lengkap', $fields)) {
            $dataUpdate['nama_lengkap'] = $nama;
        } elseif (in_array('nama', $fields)) {
            $dataUpdate['nama'] = $nama;
        } elseif (in_array('username', $fields)) {
            $dataUpdate['username'] = $nama;
        }

        if (in_array('telepon', $fields)) {
            $dataUpdate['telepon'] = $telepon;
        } elseif (in_array('no_hp', $fields)) {
            $dataUpdate['no_hp'] = $telepon;
        }

        // Lakukan update jika ada data
        if (!empty($dataUpdate)) {
            $userModel->update($user_id, $dataUpdate);
            return redirect()->to('/siswa/profil')->with('success', 'Profil berhasil diperbarui!');
        } else {
            return redirect()->to('/siswa/profil')->with('error', 'Gagal memperbarui profil, kolom database tidak cocok.');
        }
    }
}