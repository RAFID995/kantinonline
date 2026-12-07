<?php namespace App\Models;

use CodeIgniter\Model;

class PengaturanKantinModel extends Model {
    protected $table = 'pengaturan_kantin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['status_manual', 'jam_buka', 'jam_tutup'];
    protected $useTimestamps = true;
}