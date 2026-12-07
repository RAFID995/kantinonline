<?php namespace App\Libraries;

use App\Models\PengaturanKantinModel;

class KantinLib {
    public static function cekStatusKantin() {
        $model = new PengaturanKantinModel();
        $setting = $model->first();

        if (!$setting) return false;
        if ($setting['status_manual'] === 'buka') return true;
        if ($setting['status_manual'] === 'tutup') return false;

        $currentTime = date('H:i:s');
        if ($currentTime >= $setting['jam_buka'] && $currentTime <= $setting['jam_tutup']) {
            return true;
        }

        return false;
    }
}