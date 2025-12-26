<?php namespace App\Models;

use CodeIgniter\Model;

class StokKeluarModel extends Model
{
    protected $table = 'stok_keluar';
    protected $primaryKey = 'id';
    protected $allowedFields = ['barang_id', 'jumlah', 'tanggal', 'keterangan'];
}
