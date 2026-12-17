<?php

namespace App\Http\Controllers;

use App\Support\Konten;
use App\Support\PageCache;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TurController extends Controller
{
    public function index(Request $r): Response
    {
        return $this->halaman($r, 'tur.index', 'tur');
    }

    public function data(Request $r): Response
    {
        return $this->halaman($r, 'tur.data', 'data');
    }

    public function json(): \Illuminate\Http\JsonResponse
    {
        $k = Konten::ambil();
        $s = $k['s'];

        return response()->json([
            'unit' => $s['unit_nama'],
            'bumdes' => $s['bumdes_nama'],
            'diperbarui' => $k['diperbarui'],
            'kandang' => $k['kandang']->map->only(['nama', 'populasi', 'status', 'kolam']),
            'total_ayam' => $k['total'],
            'produksi_kg_per_hari' => $k['kg'],
            'butir_per_kg' => [(int) $s['butir_per_kg_min'], (int) $s['butir_per_kg_max']],
            'perkiraan_butir_per_hari' => [$k['butirMin'], $k['butirMax']],
            'hdp_persen_perkiraan' => $k['hdp'],
            'jumlah_karyawan' => $s['jumlah_karyawan'] !== '' ? (int) $s['jumlah_karyawan'] : null,
            'parameter' => collect($s)->only(['strain', 'umur_datang', 'umur_afkir', 'pakan_racikan', 'jumlah_kolam', 'ukuran_kolam', 'panen_patin'])->map(fn ($v) => $v !== '' ? $v : null),
        ], 200, ['Cache-Control' => 'public, max-age=300'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    private function halaman(Request $r, string $view, string $kunci): Response
    {
        $html = PageCache::remember($kunci.':'.$r->getHttpHost(), function () use ($view) {
            $html = view($view, Konten::ambil())->render();

            // perkecil HTML: buang indentasi & baris kosong
            return preg_replace(['/\n\s+/', '/>\s{2,}</'], ["\n", '><'], $html);
        });

        $etag = '"'.md5($html).'"';
        $res = response($html, 200, [
            'Content-Type' => 'text/html; charset=UTF-8',
            // selalu cek ulang ke server (murah: dijawab 304 lewat ETag) agar perubahan admin langsung tampil
            'Cache-Control' => 'public, no-cache',
            'ETag' => $etag,
        ]);
        if (in_array($etag, $r->getETags(), true)) {
            $res->setNotModified();
        }

        return $res;
    }
}
