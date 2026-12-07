<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengaturanKantinModel;

class KantinController extends BaseController {
    public function index() {
        $model = new PengaturanKantinModel();
        $data['setting'] = $model->first();
        return view('admin/kantin/pengaturan', $data);
    }

    public function updateSetting() {
        $model = new PengaturanKantinModel();
        $model->update(1, [
            'status_manual' => $this->request->getPost('status_manual'),
            'jam_buka' => $this->request->getPost('jam_buka'),
            'jam_tutup' => $this->request->getPost('jam_tutup')
        ]);
        return redirect()->back()->with('success', 'Pengaturan kantin diperbarui.');
    }
}