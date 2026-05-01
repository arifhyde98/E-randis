<?php

namespace App\Controllers;

use App\Models\KendaraanDinasModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('welcome_message');
    }

    public function cekKendaraan()
    {
        $plate = strtoupper(trim((string) $this->request->getGet('plate')));
        $normalizedPlate = preg_replace('/[^A-Z0-9]/', '', $plate);

        if ($normalizedPlate === '') {
            return $this->response->setJSON([
                'found' => false,
                'message' => 'Masukkan nomor polisi terlebih dahulu.',
            ]);
        }

        $kendaraanModel = new KendaraanDinasModel();
        $kendaraan = $kendaraanModel
            ->groupStart()
            ->where('UPPER(nomor_polisi)', $plate)
            ->orWhere("REPLACE(UPPER(nomor_polisi), ' ', '')", $normalizedPlate)
            ->groupEnd()
            ->first();

        if (! $kendaraan) {
            return $this->response->setJSON([
                'found' => false,
                'message' => 'Data kendaraan dengan nomor polisi ' . $plate . ' tidak ditemukan.',
            ]);
        }

        return $this->response->setJSON([
            'found' => true,
            'data' => [
                'nomor_polisi' => $kendaraan['nomor_polisi'],
                'jenis' => $kendaraan['jenis'],
                'merk_tipe' => trim($kendaraan['merk'] . ' ' . ($kendaraan['tipe'] ?? '')),
                'tahun' => $kendaraan['tahun'] ?: '-',
                'warna' => $kendaraan['warna'] ?: '-',
                'kondisi' => $kendaraan['kondisi'],
                'status' => $kendaraan['status'],
                'pemegang' => 'Belum ditetapkan',
                'jabatan' => '-',
                'unit_kerja' => '-',
                'updated_at' => $kendaraan['updated_at'] ?: $kendaraan['created_at'],
            ],
        ]);
    }
}
