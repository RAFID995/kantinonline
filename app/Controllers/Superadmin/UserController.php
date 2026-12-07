<?php namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController {

    public function index() {
        $userModel = new UserModel();
        $perPage = 10;

        $builder = $userModel->whereIn('role', ['admin', 'siswa'])
                              ->orderBy('id', 'DESC');

        $data['users'] = $builder->paginate($perPage);
        $data['pager'] = $userModel->pager;

        // Hitung ringkasan dari SELURUH data (bukan cuma halaman yang tampil)
        $semuaUser = $userModel->whereIn('role', ['admin', 'siswa'])->findAll();
        $data['totalAkun'] = count($semuaUser);
        $data['totalAdminRow'] = 0;
        $data['totalSiswaRow'] = 0;
        foreach ($semuaUser as $uu) {
            if ($uu['role'] == 'admin') $data['totalAdminRow']++;
            elseif ($uu['role'] == 'siswa') $data['totalSiswaRow']++;
        }

        return view('superadmin/users/index', $data);
    }

    public function create() {
        return view('superadmin/users/create');
    }

    public function store() {
        $userModel = new UserModel();

        // Cegah pembuatan role superadmin lewat form ini
        $role = $this->request->getPost('role');
        if (!in_array($role, ['admin', 'siswa'])) {
            $role = 'siswa';
        }

        $userModel->save([
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),
            'role'     => $role,
        ]);

        return redirect()->to('/superadmin/users')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit($id) {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (empty($user) || $user['role'] == 'superadmin') {
            return redirect()->to('/superadmin/users')->with('error', 'Akun tidak ditemukan.');
        }

        $data['user'] = $user;
        return view('superadmin/users/edit', $data);
    }

    public function update($id) {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        if (empty($user) || $user['role'] == 'superadmin') {
            return redirect()->to('/superadmin/users')->with('error', 'Akun tidak ditemukan.');
        }

        $role = $this->request->getPost('role');
        if (!in_array($role, ['admin', 'siswa'])) {
            $role = $user['role'];
        }

        $dataUpdate = [
            'nama'     => $this->request->getPost('nama'),
            'username' => $this->request->getPost('username'),
            'role'     => $role,
        ];

        // Password hanya diupdate kalau diisi (biar tidak reset ke kosong)
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $dataUpdate['password'] = $password;
        }

        $userModel->update($id, $dataUpdate);

        return redirect()->to('/superadmin/users')->with('success', 'Akun berhasil diperbarui.');
    }

    public function delete($id) {
        $userModel = new UserModel();
        $user = $userModel->find($id);

        // Tidak boleh hapus akun superadmin lewat sini
        if (empty($user) || $user['role'] == 'superadmin') {
            return redirect()->to('/superadmin/users')->with('error', 'Akun tidak bisa dihapus.');
        }

        $userModel->delete($id);
        return redirect()->to('/superadmin/users')->with('success', 'Akun berhasil dihapus.');
    }
}