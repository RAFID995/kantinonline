<?php namespace App\Controllers\Superadmin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class DashboardController extends BaseController {
    public function index() {
        $userModel = new UserModel();

        $data['totalAdmin'] = $userModel->where('role', 'admin')->countAllResults();
        $data['totalSiswa'] = $userModel->where('role', 'siswa')->countAllResults();

        return view('superadmin/dashboard', $data);
    }
}