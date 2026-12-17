<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends CrudController
{
    protected string $model = Faq::class;
    protected string $rute = 'admin.faq';
    protected string $judul = 'Tanya Jawab (FAQ)';
    protected string $bantuan = 'Tambahkan pertanyaan yang sering diajukan pengunjung. Angka seperti {total_ayam} atau {produksi_kg} akan terisi otomatis.';

    protected function kolomFilter(): ?string
    {
        return 'kategori';
    }

    protected function kolom(): array
    {
        return ['kategori' => 'Kategori', 'pertanyaan' => 'Pertanyaan', 'aktif' => 'Tampil'];
    }

    protected function field(): array
    {
        return [
            'kategori' => ['label' => 'Kategori', 'tipe' => 'pilih', 'opsi' => config('tur.kategori_faq'), 'aturan' => 'required|in:'.implode(',', array_keys(config('tur.kategori_faq')))],
            'pertanyaan' => ['label' => 'Pertanyaan', 'tipe' => 'teks', 'aturan' => 'required|string|max:190'],
            'jawaban' => ['label' => 'Jawaban', 'tipe' => 'panjang', 'aturan' => 'required|string|max:3000'],
            'aktif' => ['label' => 'Tampilkan di halaman tur', 'tipe' => 'centang', 'aturan' => 'nullable'],
            'urutan' => ['label' => 'Urutan tampil', 'tipe' => 'angka', 'aturan' => 'nullable|integer|min:0'],
        ];
    }
}
