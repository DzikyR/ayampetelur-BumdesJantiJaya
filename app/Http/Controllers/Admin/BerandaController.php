<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Foto;
use App\Models\Kandang;
use App\Models\Tahapan;
use App\Support\PageCache;

class BerandaController extends Controller
{
    public function __invoke()
    {
        return view('admin.beranda', [
            'jumlah' => [
                'Kandang' => [Kandang::count(), route('admin.kandang.index')],
                'Isi bagian tur' => [Tahapan::count(), route('admin.tahapan.index')],
                'Tanya jawab' => [Faq::count(), route('admin.faq.index')],
                'Foto' => [Foto::count(), route('admin.foto.index')],
            ],
            'ukuranFoto' => (int) Foto::sum('ukuran_kb'),
        ]);
    }

    public function segarkan()
    {
        PageCache::flush();

        return back()->with('ok', 'Cache halaman dibersihkan.');
    }
}
