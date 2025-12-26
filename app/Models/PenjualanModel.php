<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_barang', 'jumlah_keluar', 'tanggal_keluar', 'keterangan'];
}
