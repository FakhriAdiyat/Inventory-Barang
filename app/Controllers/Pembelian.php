<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\PembelianModel;

class Pembelian extends BaseController
{
    public function index()
    {
        $pembelian = new PembelianModel();
        return view('pembelian/index', ['data' => $pembelian->findAll()]);
    }

    public function create()
    {
        $barang = new BarangModel();
        return view('pembelian/create', ['barang' => $barang->findAll()]);
    }

    public function store()
    {
        $pembelian = new PembelianModel();
        $barangModel = new BarangModel();

        $id_barang = $this->request->getPost('id_barang');
        $jumlah = (int)$this->request->getPost('jumlah_masuk');

        // 1. Simpan transaksi pembelian
        $pembelian->save([
            'id_barang' => $id_barang,
            'jumlah_masuk' => $jumlah,
            'tanggal_masuk' => date('Y-m-d')
        ]);

        // 2. Update stok barang otomatis
        $barang = $barangModel->find($id_barang);
        $stok_baru = $barang['stok'] + $jumlah;

        $barangModel->update($id_barang, ['stok' => $stok_baru]);

        return redirect()->to('/pembelian')->with('success', 'Stok berhasil ditambah');
    }
}
