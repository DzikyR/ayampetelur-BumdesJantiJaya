<?php

namespace App\Support;

use Illuminate\Support\Str;
use RuntimeException;

/**
 * Konversi foto unggahan ke WebP (lebar 480 & 800 px) memakai GD bawaan PHP,
 * tanpa paket tambahan. Hasil disimpan di public/uploads/foto agar mudah di
 * hosting kampus (tidak butuh storage:link).
 *
 * GD membuka gambar utuh ke memori (± lebar × tinggi × 4 byte), jadi ukuran
 * piksel diperiksa dulu dari header file sebelum gambar dibuka.
 * Pesan RuntimeException aman ditampilkan ke pengelola.
 */
class FotoService
{
    public const LEBAR = [480, 800];
    public const KUALITAS = 60;
    public const MAKS_SISI = 4000;

    public static function folder(): string
    {
        $dir = public_path('uploads/foto');
        if (! is_dir($dir) && ! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
            throw new RuntimeException('Folder public/uploads/foto tidak bisa dibuat. Hubungi pengelola hosting.');
        }
        if (! is_writable($dir)) {
            throw new RuntimeException('Folder public/uploads/foto tidak bisa ditulis server. Hubungi pengelola hosting.');
        }

        return $dir;
    }

    /** @return array{file:string,lebar:int,tinggi:int,ukuran_kb:int} */
    public static function simpan(string $sumber): array
    {
        $dir = self::folder();
        $img = self::buka($sumber);
        $nama = Str::lower(Str::random(12));
        $w0 = imagesx($img);
        $h0 = imagesy($img);
        $hasil = ['file' => $nama, 'lebar' => 0, 'tinggi' => 0, 'ukuran_kb' => 0];

        try {
            foreach (self::LEBAR as $target) {
                // nama file selalu -480 dan -800, walau foto asli lebih kecil
                $w = min($target, $w0);
                $h = max(1, (int) round($h0 * $w / $w0));
                $kecil = imagescale($img, $w, $h, IMG_BICUBIC);
                $path = "{$dir}/{$nama}-{$target}.webp";
                $ok = $kecil && imagewebp($kecil, $path, self::KUALITAS);
                if ($kecil) {
                    imagedestroy($kecil);
                }
                if (! $ok) {
                    throw new RuntimeException('Gagal menyimpan foto ke server. Coba lagi beberapa saat lagi.');
                }
                $hasil['lebar'] = $w;
                $hasil['tinggi'] = $h;
                $hasil['ukuran_kb'] = (int) ceil(filesize($path) / 1024);
            }
        } catch (RuntimeException $e) {
            self::hapus($nama); // buang file setengah jadi

            throw $e;
        } finally {
            imagedestroy($img);
        }

        return $hasil;
    }

    /** Logo: tinggi 120 px, transparansi dipertahankan. */
    public static function simpanLogo(string $sumber, string $kunci, int $tinggi = 120): string
    {
        $dir = self::folder();
        $img = self::buka($sumber);
        $h = min($tinggi, imagesy($img));
        $w = max(1, (int) round(imagesx($img) * $h / imagesy($img)));
        $kecil = imagecreatetruecolor($w, $h);
        imagealphablending($kecil, false);
        imagesavealpha($kecil, true);
        imagecopyresampled($kecil, $img, 0, 0, 0, 0, $w, $h, imagesx($img), imagesy($img));
        imagedestroy($img);
        $file = $kunci.'-'.Str::lower(Str::random(6)).'.webp';
        $ok = imagewebp($kecil, $dir.'/'.$file, 85);
        imagedestroy($kecil);
        if (! $ok) {
            self::hapus($file);

            throw new RuntimeException('Gagal menyimpan gambar ke server. Coba lagi beberapa saat lagi.');
        }

        return $file;
    }

    public static function hapus(string $nama): void
    {
        foreach (glob(public_path('uploads/foto').'/'.basename($nama).'*') ?: [] as $f) {
            @unlink($f);
        }
    }

    /** Batas unggah efektif per file (KB): aturan validasi dibatasi upload_max_filesize & post_max_size PHP. */
    public static function batasKb(int $aturan): int
    {
        $php = array_filter([self::bytes(ini_get('upload_max_filesize')), self::bytes(ini_get('post_max_size'))]);

        return (int) min($aturan, $php ? floor(min($php) / 1024) : $aturan);
    }

    /** Ubah nilai php.ini seperti "128M" ke byte; 0 berarti tanpa batas. */
    public static function bytes(string|false $v): int
    {
        $v = trim((string) $v);
        if ($v === '' || $v === '-1') {
            return 0;
        }
        $n = (int) $v;

        return match (strtolower(substr($v, -1))) {
            'g' => $n << 30,
            'm' => $n << 20,
            'k' => $n << 10,
            default => $n,
        };
    }

    private static function buka(string $sumber)
    {
        $info = @getimagesize($sumber);
        if ($info === false) {
            throw new RuntimeException('File bukan gambar atau rusak. Gunakan JPG, PNG, atau WebP.');
        }
        [$w, $h, $tipe] = $info;
        if (! in_array($tipe, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            throw new RuntimeException('Format gambar tidak didukung. Gunakan JPG, PNG, atau WebP.');
        }
        if ($tipe === IMAGETYPE_WEBP && ! (imagetypes() & IMG_WEBP)) {
            throw new RuntimeException('Server belum mendukung WebP. Unggah gambar JPG atau PNG.');
        }
        if (max($w, $h) > self::MAKS_SISI) {
            throw new RuntimeException("Ukuran gambar terlalu besar ({$w}×{$h} px). Maksimal ".self::MAKS_SISI.' px pada sisi terpanjang. Perkecil dulu gambarnya, lalu unggah ulang.');
        }

        $putar = 1;
        if ($tipe === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $putar = (int) (@exif_read_data($sumber)['Orientation'] ?? 1);
        }
        self::cekMemori($w, $h, in_array($putar, [3, 6, 8], true));

        $img = match ($tipe) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sumber),
            IMAGETYPE_PNG => @imagecreatefrompng($sumber),
            IMAGETYPE_WEBP => @imagecreatefromwebp($sumber),
        };
        if (! $img) {
            throw new RuntimeException('Gambar tidak bisa dibaca. File mungkin rusak; coba simpan ulang lalu unggah lagi.');
        }
        if (! imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }
        $diputar = match ($putar) {
            3 => imagerotate($img, 180, 0),
            6 => imagerotate($img, -90, 0),
            8 => imagerotate($img, 90, 0),
            default => $img,
        };
        if ($diputar !== $img && $diputar !== false) {
            imagedestroy($img);
            $img = $diputar;
        }

        return $img;
    }

    /** Tolak gambar yang akan menghabiskan memori PHP, sebelum GD membukanya (fatal error tak bisa ditangkap). */
    private static function cekMemori(int $w, int $h, bool $diputar): void
    {
        $batas = self::bytes(ini_get('memory_limit'));
        if ($batas === 0) {
            return;
        }
        // 4 byte/piksel untuk gambar utuh, + salinan bila diputar, + cadangan konversi palet & hasil kecil
        $perlu = $w * $h * ($diputar ? 9 : 5) + (8 << 20);
        $sisa = $batas - memory_get_usage(true);
        if ($perlu > $sisa) {
            throw new RuntimeException(sprintf(
                'Gambar %d×%d px butuh memori server sekitar %d MB, sedangkan yang tersedia %d MB. Perkecil dulu gambarnya, lalu unggah ulang.',
                $w, $h, ceil($perlu / 1048576), max(0, floor($sisa / 1048576)),
            ));
        }
    }
}
