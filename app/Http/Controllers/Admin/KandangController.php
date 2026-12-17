<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kandang;

class KandangController extends CrudController
{
    protected string $model = Kandang::class;
    protected string $rute = 'admin.kandang';
    protected string $judul = 'Kandang';
    protected string $bantuan = 'Jumlah ayam per kandang. Isi status "Sedang bertelur" agar halaman /data bisa menghitung perkiraan hen-day production.';

    protected function kolom(): array
    {
        return ['nama' => 'Nama', 'populasi' => 'Populasi', 'status' => 'Status', 'kolam' => 'Kolam'];
    }

    protected function field(): array
    {
        return [
            'nama' => ['label' => 'Nama kandang', 'tipe' => 'teks', 'aturan' => 'required|string|max:60'],
            'populasi' => ['label' => 'Populasi (ekor)', 'tipe' => 'angka', 'aturan' => 'required|integer|min:0|max:1000000'],
            'status' => ['label' => 'Status', 'tipe' => 'pilih', 'opsi' => config('tur.status_kandang'), 'aturan' => 'nullable|string|max:20'],
            'kolam' => ['label' => 'Kolam di bawahnya', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:60', 'bantuan' => 'Tulis nama yang sama untuk kandang yang berbagi satu kolam, misalnya "Kolam 2".'],
            'catatan' => ['label' => 'Catatan (tampil di /data)', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:190'],
            'urutan' => ['label' => 'Urutan tampil', 'tipe' => 'angka', 'aturan' => 'nullable|integer|min:0'],
        ];
    }
}
