<?php namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController {
    public function login() {
        return view('auth/login');
    }

    public function prosesLogin() {
        $session = session();
        $model = new UserModel();
        
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        
        $user = $model->where('username', $username)->first();
        
        // Pengecekan teks biasa (plain text)
        if ($user && $password === $user['password']) {
            $session->set([
                'id' => $user['id'],
                'nama' => $user['nama'],
                'role' => $user['role'],
                'logged_in' => TRUE
            ]);
            
            if ($user['role'] == 'superadmin') {
    return redirect()->to('/superadmin/dashboard');
} elseif ($user['role'] == 'admin') {
    return redirect()->to('/admin/dashboard');
} else {
    return redirect()->to('/siswa/dashboard');
}
        }
        
        return redirect()->back()->with('error', 'Username atau Password salah.');
    }

    public function logout() {
        session()->destroy();
        return redirect()->to('/login');
    }
}