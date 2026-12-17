<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Support\FotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PengaturanController extends Controller
{
    public function edit(Request $r)
    {
        $grup = config('tur.grup');
        $tab = $this->tab($r->query('tab'));

        return view('admin.pengaturan', ['grup' => $grup, 'tab' => $tab, 'isi' => $grup[$tab], 's' => Pengaturan::semua()]);
    }

    public function update(Request $r)
    {
        $tab = $this->tab($r->input('tab'));
        $isi = config('tur.grup')[$tab];

        if ($r->boolean('reset_warna')) {
            foreach ($isi as $k => $d) {
                if ($d['tipe'] === 'warna') {
                    Pengaturan::simpan($k, $d['awal']);
                }
            }

            return redirect()->route('admin.pengaturan', ['tab' => Str::slug($tab)])->with('ok', 'Warna dikembalikan ke warna awal.');
        }

        $aturan = [];
        foreach ($isi as $k => $d) {
            $aturan[$k] = match ($d['tipe']) {
                'angka' => 'nullable|numeric|min:0',
                'gambar' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
                'panjang' => 'nullable|string|max:3000',
                'warna' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
                'url' => 'nullable|url:http,https|max:500',
                'centang' => 'nullable',
                default => 'nullable|string|max:255',
            };
        }
        $pesan = [
            'regex' => 'Kolom :attribute harus berupa kode warna, misalnya #1b5f7c.',
            'url' => 'Kolom :attribute harus berupa tautan lengkap yang diawali https://',
        ];
        foreach ($isi as $k => $d) {
            if ($d['tipe'] === 'gambar') {
                $pesan += [
                    "$k.file" => ':attribute gagal diunggah.',
                    "$k.uploaded" => ':attribute gagal diunggah; ukurannya mungkin melebihi batas server ('.ini_get('upload_max_filesize').').',
                    "$k.mimes" => ':attribute harus berupa gambar JPG, PNG, atau WebP.',
                    "$k.max" => ':attribute maksimal 5 MB.',
                ];
            }
        }
        $r->validate($aturan, $pesan, collect($isi)->map(fn ($d) => $d['label'])->all());
        $lama = Pengaturan::semua();
        $gagal = [];

        foreach ($isi as $k => $d) {
            if ($d['tipe'] === 'gambar') {
                if ($r->boolean('hapus_'.$k) && $lama[$k]) {
                    FotoService::hapus($lama[$k]);
                    Pengaturan::simpan($k, '');
                    $lama[$k] = '';
                }
                if ($r->hasFile($k)) {
                    try {
                        $baru = FotoService::simpanLogo($r->file($k)->getRealPath(), $k, $k === 'favicon' ? 96 : 120);
                    } catch (RuntimeException $e) {
                        $gagal[$k] = "{$d['label']}: {$e->getMessage()}";

                        continue;
                    } catch (Throwable $e) {
                        report($e);
                        $gagal[$k] = "{$d['label']}: terjadi kesalahan tak terduga saat memproses gambar. Coba gambar lain, atau hubungi pengelola teknis.";

                        continue;
                    }
                    // gambar lama baru dihapus setelah gambar baru berhasil disimpan
                    if ($lama[$k]) {
                        FotoService::hapus($lama[$k]);
                    }
                    Pengaturan::simpan($k, $baru);
                }

                continue;
            }
            if (! $r->exists($k)) {
                continue; // kolom tidak dikirim: biarkan nilai lama
            }
            $v = $d['tipe'] === 'centang' ? ($r->boolean($k) ? '1' : '0') : trim((string) $r->input($k, ''));
            if ($d['tipe'] === 'warna') {
                $v = strtolower($v ?: $d['awal']);
            }
            if ($v !== (string) $lama[$k]) {
                Pengaturan::simpan($k, $v);
            }
        }

        $res = redirect()->route('admin.pengaturan', ['tab' => Str::slug($tab)]);
        if ($gagal) {
            return $res->withErrors($gagal)->with('ok', "Isian lain di $tab tersimpan, tetapi ada gambar yang gagal diunggah (lihat tanda merah).");
        }

        return $res->with('ok', "Pengaturan $tab tersimpan. Halaman tur sudah diperbarui.");
    }

    private function tab(?string $slug): string
    {
        foreach (array_keys(config('tur.grup')) as $nama) {
            if (Str::slug($nama) === $slug || $nama === $slug) {
                return $nama;
            }
        }

        return array_key_first(config('tur.grup'));
    }
}
