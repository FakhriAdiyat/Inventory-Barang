<?php namespace App\Models;

use CodeIgniter\Model;

class StokMasukModel extends Model
{
    protected $table = 'stok_masuk';
    protected $primaryKey = 'id';
    protected $allowedFields = ['barang_id', 'jumlah', 'tanggal', 'keterangan'];
}
