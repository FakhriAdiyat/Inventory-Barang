<?php

namespace App\Controllers;

use App\Models\BarangModel;
use CodeIgniter\Controller;

class Barang extends Controller
{
    public function index()
    {
        $model = new BarangModel();
        $data['title'] = 'Data Barang';
        $data['barang'] = $model->findAll();

        return view('barang/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Barang';
        return view('barang/create', $data);
    }

    public function store()
    {
        $model = new BarangModel();

        $model->save([
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jumlah' => $this->request->getPost('jumlah'),
            'satuan' => $this->request->getPost('satuan'),
            'lokasi' => $this->request->getPost('lokasi'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk')
        ]);

        return redirect()->to('/barang');
    }

    public function edit($id)
    {
        $model = new BarangModel();
        $data['title'] = 'Edit Barang';
        $data['barang'] = $model->find($id);

        return view('barang/edit', $data);
    }

    public function update($id)
    {
        $model = new BarangModel();

        $model->update($id, [
            'kode_barang' => $this->request->getPost('kode_barang'),
            'nama_barang' => $this->request->getPost('nama_barang'),
            'jumlah' => $this->request->getPost('jumlah'),
            'satuan' => $this->request->getPost('satuan'),
            'lokasi' => $this->request->getPost('lokasi'),
            'tanggal_masuk' => $this->request->getPost('tanggal_masuk')
        ]);

        return redirect()->to('/barang');
    }

    public function delete($id)
    {
        $model = new BarangModel();
        $model->delete($id);

        return redirect()->to('/barang');
    }
}
