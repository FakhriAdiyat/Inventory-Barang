<?php

namespace App\Controllers;
use App\Models\BarangModel;
use App\Models\StokMasukModel;
use App\Models\StokKeluarModel;

class LaporanController extends BaseController
{
    public function index()
    {
        $barang = new BarangModel();
        $masuk  = new StokMasukModel();
        $keluar = new StokKeluarModel();

        $data['barang'] = $barang->findAll();
        $data['stok_masuk'] = $masuk->findAll();
        $data['stok_keluar'] = $keluar->findAll();

        return view('laporan/index', $data);
    }
}
