<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tahapan;

class TahapanController extends CrudController
{
    protected string $model = Tahapan::class;
    protected string $rute = 'admin.tahapan';
    protected string $judul = 'Isi Bagian Tur';
    protected string $bantuan = 'Butir-butir isi tiap bagian tur (timeline, bahan pakan, alur kolam, dan seterusnya). Pada bagian "Sistem Kolam", kolom Label dipakai sebagai subjudul: Alur, Manfaat, atau Tantangan. Tulis {total_ayam}, {produksi_kg}, {butir_harian}, {butir_per_kg}, {umur_datang}, {umur_afkir}, atau {jumlah_kandang} agar angka terisi otomatis.';

    protected function kolomFilter(): ?string
    {
        return 'grup';
    }

    protected function urut($q)
    {
        return $q->orderBy('grup')->orderBy('urutan')->orderBy('id');
    }

    protected function kolom(): array
    {
        return ['grup' => 'Bagian', 'label' => 'Label', 'judul' => 'Judul'];
    }

    protected function field(): array
    {
        return [
            'grup' => ['label' => 'Bagian', 'tipe' => 'pilih', 'opsi' => config('tur.grup_tahapan'), 'aturan' => 'required|in:'.implode(',', array_keys(config('tur.grup_tahapan')))],
            'judul' => ['label' => 'Judul', 'tipe' => 'teks', 'aturan' => 'required|string|max:120'],
            'label' => ['label' => 'Label kecil (opsional)', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:60', 'bantuan' => 'Misalnya umur ayam pada timeline, atau Alur/Manfaat/Tantangan pada bagian kolam.'],
            'isi' => ['label' => 'Isi', 'tipe' => 'panjang', 'aturan' => 'required|string|max:2000', 'bantuan' => 'Gunakan **teks** untuk huruf tebal.'],
            'urutan' => ['label' => 'Urutan tampil', 'tipe' => 'angka', 'aturan' => 'nullable|integer|min:0'],
        ];
    }
}
