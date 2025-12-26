<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\BarangModel;

class Dashboard extends Controller
{
    public function index()
    {
        $session = session();

        // Cek apakah user sudah login
        if (!$session->get('logged_in')) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu!');
        }

        $model = new BarangModel();

        // Hitung seluruh barang
        $totalBarang = $model->countAll();

        // Hitung barang stok menipis (misal stok < 5)
        $stokMenipis = $model->where('stok <', 5)->countAllResults();

        // Kirim data ke view
        return view('dashboard', [
            'totalBarang' => $totalBarang,
            'stokMenipis' => $stokMenipis
        ]);
    }
}
