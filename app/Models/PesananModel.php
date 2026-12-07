<?php namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model {
    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_pesanan', 'user_id', 'total_harga', 'status_pesanan', 'status_pembayaran', 'alasan_batal'];
    protected $useTimestamps = true;
}