<?php

namespace App\Controllers;
use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    public function index()
    {
        $model = new SupplierModel();
        $data['supplier'] = $model->findAll();
        return view('supplier/index', $data);
    }

    public function store()
    {
        $model = new SupplierModel();
        $model->insert([
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'telepon'       => $this->request->getPost('telepon'),
            'alamat'        => $this->request->getPost('alamat'),
            'keterangan'    => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/supplier');
    }

    public function delete($id)
    {
        $model = new SupplierModel();
        $model->delete($id);
        return redirect()->to('/supplier');
    }
}
