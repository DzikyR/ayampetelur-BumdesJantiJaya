<?php

use App\Models\User;
use App\Support\PageCache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

Artisan::command('tur:admin {email?} {--nama=}', function (?string $email = null) {
    $email ??= text('Email pengelola', required: true);
    $nama = $this->option('nama') ?: text('Nama', default: 'Pengelola', required: true);
    $sandi = password('Kata sandi (min. 8 karakter)', required: true, validate: fn ($v) => strlen($v) < 8 ? 'Minimal 8 karakter.' : null);
    User::updateOrCreate(['email' => $email], ['name' => $nama, 'password' => $sandi]);
    $this->info("Akun pengelola {$email} siap. Masuk di /admin/masuk");
})->purpose('Membuat atau mereset akun pengelola admin');

// Snapshot konten publik (tanpa akun & sesi) untuk pratinjau statis GitHub Pages atau memindahkan isi ke server lain.
$tabelKonten = ['pengaturan', 'kandang', 'tahapan', 'faq', 'foto'];

Artisan::command('tur:ekspor-konten {file=database/konten.json}', function (string $file) use ($tabelKonten) {
    $isi = [];
    foreach ($tabelKonten as $t) {
        $isi[$t] = DB::table($t)->get()->map(fn ($r) => (array) $r)->all();
    }
    file_put_contents(base_path($file), json_encode($isi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n");
    $this->info('Konten diekspor ke '.$file.': '.collect($isi)->map(fn ($r, $t) => count($r).' '.$t)->implode(', '));
})->purpose('Mengekspor konten tur (pengaturan, kandang, isi tur, FAQ, foto) ke file JSON');

Artisan::command('tur:impor-konten {file=database/konten.json}', function (string $file) use ($tabelKonten) {
    $path = base_path($file);
    if (! is_file($path)) {
        $this->error("File $file tidak ditemukan.");

        return 1;
    }
    $isi = json_decode(file_get_contents($path), true);
    if (! is_array($isi)) {
        $this->error("File $file bukan JSON yang valid.");

        return 1;
    }
    DB::transaction(function () use ($isi, $tabelKonten) {
        foreach ($tabelKonten as $t) {
            DB::table($t)->delete();
            foreach (array_chunk($isi[$t] ?? [], 100) as $baris) {
                DB::table($t)->insert($baris);
            }
        }
    });
    PageCache::flush();

    // gambar yang dirujuk konten harus ada di public/uploads/foto
    $hilang = collect($isi['foto'] ?? [])->pluck('file')->map(fn ($f) => "$f-800.webp")
        ->merge(collect($isi['pengaturan'] ?? [])->whereIn('kunci', ['logo_tsu', 'logo_bumdes', 'favicon'])->pluck('nilai')->filter())
        ->reject(fn ($f) => is_file(public_path('uploads/foto/'.$f)));
    foreach ($hilang as $f) {
        $this->warn("Gambar tidak ditemukan: public/uploads/foto/$f");
    }
    $this->info('Konten diimpor dari '.$file.'.');
})->purpose('Mengganti konten tur dengan isi file JSON hasil tur:ekspor-konten');
