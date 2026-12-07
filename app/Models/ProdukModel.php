<?php namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model {
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['kategori_id', 'nama_produk', 'harga', 'stok', 'gambar', 'deskripsi'];
    protected $useTimestamps = true;
}