<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\PenjualanModel;

class Penjualan extends BaseController
{
    public function index()
    {
        $penjualan = new PenjualanModel();
        return view('penjualan/index', ['data' => $penjualan->findAll()]);
    }

    public function create()
    {
        $barang = new BarangModel();
        return view('penjualan/create', ['barang' => $barang->findAll()]);
    }

    public function store()
    {
        $penjualan = new PenjualanModel();
        $barangModel = new BarangModel();

        $id_barang = $this->request->getPost('id_barang');
        $jumlah = (int)$this->request->getPost('jumlah_keluar');

        // Ambil stok sekarang
        $barang = $barangModel->find($id_barang);

        if ($jumlah > $barang['stok']) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi!');
        }

        // 1. Simpan transaksi penjualan
        $penjualan->save([
            'id_barang' => $id_barang,
            'jumlah_keluar' => $jumlah,
            'tanggal_keluar' => date('Y-m-d')
        ]);

        // 2. Kurangi stok otomatis
        $stok_baru = $barang['stok'] - $jumlah;

        $barangModel->update($id_barang, ['stok' => $stok_baru]);

        return redirect()->to('/penjualan')->with('success', 'Stok berhasil dikurangi');
    }
}
