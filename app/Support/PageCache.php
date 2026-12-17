<?php

namespace App\Support;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Cache HTML halaman publik. Setiap perubahan data di admin memanggil flush(),
 * sehingga pengunjung selalu mendapat versi terbaru tanpa query ulang.
 */
class PageCache
{
    public static function versi(): string
    {
        return (string) Cache::rememberForever('tur:versi', fn () => (string) time());
    }

    public static function remember(string $kunci, Closure $buat): string
    {
        return Cache::rememberForever('tur:halaman:'.self::versi().':'.$kunci, $buat);
    }

    public static function flush(): void
    {
        Cache::forget('tur:pengaturan');
        // harus selalu unik: versi yang terulang akan menyajikan halaman lama dari cache
        Cache::forever('tur:versi', str_replace('.', '', uniqid('', true)));
    }
}
