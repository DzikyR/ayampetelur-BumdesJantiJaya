<?php

namespace App\Support;

/** Mengubah warna dari pengaturan menjadi variabel CSS. */
class Tema
{
    public static function css(array $s): string
    {
        $p = self::hex($s['warna_utama'] ?? '', '#1b5f7c');
        $pd = self::hex($s['warna_gelap'] ?? '', '#123f54');
        $pk = self::hex($s['warna_kepala'] ?? '', '#0c2e3e');
        $y = self::hex($s['warna_aksen'] ?? '', '#f5b800');
        $bg = self::hex($s['warna_latar'] ?? '', '#f3f6f7');

        return ":root{--p:$p;--pd:$pd;--pk:$pk;--y:$y;--yt:".(self::terang($y) ? $pk : '#ffffff').';--yl:'.self::campur($y, '#ffffff', .82).';--ylt:'.self::campur($y, '#000000', .55).";--bg:$bg;--t:#1c2a31;--m:#56676f;--l:".self::campur($bg, '#7f98a3', .2).';--g:#3b7a4b}';
    }

    public static function hex(string $v, string $awal): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? strtolower($v) : $awal;
    }

    public static function terang(string $hex): bool
    {
        [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');

        return (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255 > 0.6;
    }

    /** Campur warna $a dengan $b, $t = porsi $b (0–1). */
    public static function campur(string $a, string $b, float $t): string
    {
        $x = sscanf($a, '#%02x%02x%02x');
        $y = sscanf($b, '#%02x%02x%02x');

        return sprintf('#%02x%02x%02x', ...array_map(fn ($i) => (int) round($x[$i] + ($y[$i] - $x[$i]) * $t), [0, 1, 2]));
    }

    /** Nomor WhatsApp ke format 62xxxx. */
    public static function wa(string $no): string
    {
        $no = preg_replace('/\D/', '', $no);

        return str_starts_with($no, '0') ? '62'.substr($no, 1) : $no;
    }
}
