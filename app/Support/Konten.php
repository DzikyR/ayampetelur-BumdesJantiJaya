<?php

namespace App\Support;

use App\Models\Faq;
use App\Models\Foto;
use App\Models\Kandang;
use App\Models\Pengaturan;
use App\Models\Tahapan;

/** Mengumpulkan semua data halaman tur beserta angka turunan. */
class Konten
{
    public static function ambil(): array
    {
        $s = Pengaturan::semua();
        $kandang = Kandang::orderBy('urutan')->orderBy('id')->get();
        $total = (int) $kandang->sum('populasi');
        $kg = (float) str_replace(',', '.', $s['produksi_kg'] ?: '0');
        $bMin = (int) ($s['butir_per_kg_min'] ?: 0);
        $bMax = (int) ($s['butir_per_kg_max'] ?: $bMin);
        $butirMin = (int) round($kg * $bMin);
        $butirMax = (int) round($kg * $bMax);
        $produktif = (int) $kandang->where('status', 'produksi')->sum('populasi');
        $hdp = $produktif > 0 && $butirMax > 0
            ? [round($butirMin / $produktif * 100), round($butirMax / $produktif * 100)]
            : null;

        $angka = [
            'total_ayam' => self::n($total),
            'jumlah_kandang' => (string) $kandang->count(),
            'produksi_kg' => self::n($kg),
            'butir_per_kg' => $bMin === $bMax ? (string) $bMin : "{$bMin}–{$bMax}",
            'butir_harian' => $butirMin === $butirMax ? self::n($butirMin) : self::n($butirMin).'–'.self::n($butirMax),
            'jumlah_kolam' => $s['jumlah_kolam'],
            'umur_datang' => $s['umur_datang'],
            'umur_afkir' => $s['umur_afkir'] ?: 'saat produksinya sudah tidak menguntungkan',
            'pakan_racikan' => $s['pakan_racikan'],
            'strain' => $s['strain'] ?: 'ayam petelur coklat',
        ];

        $foto = Foto::orderBy('urutan')->orderBy('id')->get()->groupBy('bagian');
        $tahap = Tahapan::orderBy('urutan')->orderBy('id')->get()->groupBy('grup');

        return [
            's' => $s,
            'angka' => $angka,
            'kandang' => $kandang,
            'kolam' => $kandang->whereNotNull('kolam')->where('kolam', '!=', '')->groupBy('kolam'),
            'total' => $total,
            'produktif' => $produktif,
            'hdp' => $hdp,
            'kg' => $kg,
            'butirMin' => $butirMin,
            'butirMax' => $butirMax,
            'foto' => $foto,
            'tahap' => $tahap,
            'faq' => Faq::where('aktif', true)->orderBy('urutan')->orderBy('id')->get()->groupBy('kategori'),
            'diperbarui' => self::terakhir(),
        ];
    }

    /** Ganti {kunci} dalam teks admin dengan angka terkini, lalu escape. */
    public static function isi(string $teks, array $angka): string
    {
        $teks = e($teks);
        $teks = preg_replace_callback('/\{(\w+)\}/', fn ($m) => isset($angka[$m[1]]) ? '<b>'.e($angka[$m[1]]).'</b>' : $m[0], $teks);
        $teks = preg_replace('/\*\*(.+?)\*\*/', '<b>$1</b>', $teks);

        return nl2br($teks, false);
    }

    public static function n(float|int $x): string
    {
        return number_format($x, fmod((float) $x, 1.0) ? 1 : 0, ',', '.');
    }

    private static function terakhir(): ?string
    {
        $t = collect([Pengaturan::max('updated_at'), Kandang::max('updated_at'), Tahapan::max('updated_at'), Faq::max('updated_at'), Foto::max('updated_at')])->filter()->max();

        return $t ? \Illuminate\Support\Carbon::parse($t)->locale('id')->translatedFormat('j F Y') : null;
    }
}
