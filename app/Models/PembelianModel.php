<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table = 'pembelian';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_barang', 'jumlah_masuk', 'tanggal_masuk', 'keterangan'];
}
