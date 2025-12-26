<?php

namespace App\Controllers;

use App\Models\BarangModel;
use App\Models\StokMasukModel;
use App\Models\StokKeluarModel;

class StokController extends BaseController
{
    // -------------------------------------------------------
    // PAGE: STOK MASUK
    // -------------------------------------------------------
    public function stokMasuk()
    {
        $barangModel = new BarangModel();
        $stokMasukModel = new StokMasukModel();

        $data['barang'] = $barangModel->findAll();
        $data['stok_masuk'] = $stokMasukModel
            ->select('stok_masuk.*, barang.nama_barang')
            ->join('barang', 'barang.id = stok_masuk.barang_id')
            ->orderBy('stok_masuk.id', 'DESC')
            ->findAll();

        return view('stok/stok_masuk', $data);
    }

    public function prosesStokMasuk()
    {
        $barangModel = new BarangModel();
        $stokMasukModel = new StokMasukModel();

        $barang_id = $this->request->getPost('barang_id');
        $jumlah = $this->request->getPost('jumlah');

        // simpan riwayat
        $stokMasukModel->insert([
            'barang_id' => $barang_id,
            'jumlah' => $jumlah,
            'tanggal' => $this->request->getPost('tanggal'),
            'keterangan' => $this->request->getPost('keterangan')
        ]);

        // update stok barang
        $barang = $barangModel->find($barang_id);

        $barangModel->update($barang_id, [
            'stok' => $barang['stok'] + $jumlah
        ]);

        return redirect()->to('/stok/masuk')->with('success', 'Stok masuk berhasil ditambahkan');
    }

    // -------------------------------------------------------
    // PAGE: STOK KELUAR
    // -------------------------------------------------------
    public function stokKeluar()
    {
        $barangModel = new BarangModel();
        $stokKeluarModel = new StokKeluarModel();

        $data['barang'] = $barangModel->findAll();
        $data['stok_keluar'] = $stokKeluarModel
            ->select('stok_keluar.*, barang.nama_barang')
            ->join('barang', 'barang.id = stok_keluar.barang_id')
            ->orderBy('stok_keluar.id', 'DESC')
            ->findAll();

        return view('stok/stok_keluar', $data);
    }

    public function prosesStokKeluar()
    {
        $barangModel = new BarangModel();
        $stokKeluarModel = new StokKeluarModel();

        $barang_id = $this->request->getPost('barang_id');
        $jumlah = $this->request->getPost('jumlah');

        $barang = $barangModel->find($barang_id);

        // stok tidak boleh kurang dari keluar
        if ($barang['stok'] < $jumlah) {
            return redirect()->back()->with('error', 'Stok tidak cukup!');
        }

        // simpan riwayat
        $stokKeluarModel->insert([
            'barang_id' => $barang_id,
            'jumlah' => $jumlah,
            'tanggal' => $this->request->getPost('tanggal'),
            'keterangan' => $this->request->getPost('keterangan')
        ]);

        // update stok barang
        $barangModel->update($barang_id, [
            'stok' => $barang['stok'] - $jumlah
        ]);

        return redirect()->to('/stok/keluar')->with('success', 'Stok keluar berhasil dicatat');
    }
}
