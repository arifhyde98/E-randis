<?php

namespace App\Controllers;

use App\Models\KendaraanDinasModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $kendaraanModel = new KendaraanDinasModel();
        $totalKendaraan = $kendaraanModel->countAllResults();
        $kendaraanAktif = $kendaraanModel->whereIn('status', ['Tersedia', 'Dipakai'])->countAllResults();
        $perluUpdate = $kendaraanModel->whereIn('status', ['Perbaikan', 'Tidak Aktif'])->countAllResults();

        return view('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'stats' => [
                'total_kendaraan' => $totalKendaraan,
                'kendaraan_aktif' => $kendaraanAktif,
                'pemegang_aktif' => 0,
                'perlu_update' => $perluUpdate,
            ],
        ]);
    }
}
