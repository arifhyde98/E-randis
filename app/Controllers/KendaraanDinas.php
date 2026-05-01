<?php

namespace App\Controllers;

use App\Models\KendaraanDinasModel;

class KendaraanDinas extends BaseController
{
    private KendaraanDinasModel $kendaraanModel;

    public function __construct()
    {
        $this->kendaraanModel = new KendaraanDinasModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $builder = $this->kendaraanModel->orderBy('nomor_polisi', 'ASC');

        if ($keyword !== '') {
            $builder
                ->groupStart()
                ->like('nomor_polisi', $keyword)
                ->orLike('jenis', $keyword)
                ->orLike('merk', $keyword)
                ->orLike('tipe', $keyword)
                ->orLike('status', $keyword)
                ->groupEnd();
        }

        return view('admin/kendaraan/index', [
            'title' => 'Data Kendaraan Dinas',
            'kendaraan' => $builder->findAll(),
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/kendaraan/form', [
            'title' => 'Tambah Kendaraan Dinas',
            'action' => '/admin/kendaraan',
            'method' => 'post',
            'kendaraan' => [],
        ]);
    }

    public function store()
    {
        $data = $this->getPayload();

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kendaraanModel->insert($data);

        return redirect()->to('/admin/kendaraan')->with('success', 'Data kendaraan berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $kendaraan = $this->kendaraanModel->find($id);

        if (! $kendaraan) {
            return redirect()->to('/admin/kendaraan')->with('error', 'Data kendaraan tidak ditemukan.');
        }

        return view('admin/kendaraan/form', [
            'title' => 'Edit Kendaraan Dinas',
            'action' => '/admin/kendaraan/' . $id,
            'method' => 'post',
            'kendaraan' => $kendaraan,
        ]);
    }

    public function update(int $id)
    {
        $kendaraan = $this->kendaraanModel->find($id);

        if (! $kendaraan) {
            return redirect()->to('/admin/kendaraan')->with('error', 'Data kendaraan tidak ditemukan.');
        }

        $data = $this->getPayload();
        $rules = $this->rules($id);

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kendaraanModel->update($id, $data);

        return redirect()->to('/admin/kendaraan')->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $kendaraan = $this->kendaraanModel->find($id);

        if (! $kendaraan) {
            return redirect()->to('/admin/kendaraan')->with('error', 'Data kendaraan tidak ditemukan.');
        }

        $this->kendaraanModel->delete($id);

        return redirect()->to('/admin/kendaraan')->with('success', 'Data kendaraan berhasil dihapus.');
    }

    private function getPayload(): array
    {
        return [
            'nomor_polisi' => strtoupper(trim((string) $this->request->getPost('nomor_polisi'))),
            'jenis' => trim((string) $this->request->getPost('jenis')),
            'merk' => trim((string) $this->request->getPost('merk')),
            'tipe' => trim((string) $this->request->getPost('tipe')),
            'tahun' => $this->request->getPost('tahun') ?: null,
            'warna' => trim((string) $this->request->getPost('warna')),
            'nomor_rangka' => trim((string) $this->request->getPost('nomor_rangka')),
            'nomor_mesin' => trim((string) $this->request->getPost('nomor_mesin')),
            'kondisi' => trim((string) $this->request->getPost('kondisi')),
            'status' => trim((string) $this->request->getPost('status')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
        ];
    }

    private function rules(?int $id = null): array
    {
        $uniqueRule = $id === null
            ? 'is_unique[kendaraan_dinas.nomor_polisi]'
            : 'is_unique[kendaraan_dinas.nomor_polisi,id,' . $id . ']';

        return [
            'nomor_polisi' => 'required|max_length[30]|' . $uniqueRule,
            'jenis' => 'required|max_length[60]',
            'merk' => 'required|max_length[80]',
            'tipe' => 'permit_empty|max_length[100]',
            'tahun' => 'permit_empty|integer|greater_than_equal_to[1900]|less_than_equal_to[2100]',
            'warna' => 'permit_empty|max_length[50]',
            'nomor_rangka' => 'permit_empty|max_length[100]',
            'nomor_mesin' => 'permit_empty|max_length[100]',
            'kondisi' => 'required|in_list[Baik,Rusak Ringan,Rusak Berat]',
            'status' => 'required|in_list[Tersedia,Dipakai,Perbaikan,Tidak Aktif]',
            'keterangan' => 'permit_empty',
        ];
    }
}
