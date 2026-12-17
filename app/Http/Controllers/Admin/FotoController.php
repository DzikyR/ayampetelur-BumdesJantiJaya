<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foto;
use App\Support\FotoService;
use Illuminate\Http\Request;
use RuntimeException;
use Throwable;

class FotoController extends Controller
{
    public function index()
    {
        return view('admin.foto', ['foto' => Foto::orderBy('bagian')->orderBy('urutan')->orderBy('id')->get()]);
    }

    public function store(Request $r)
    {
        $r->validate([
            'bagian' => 'required|in:'.implode(',', array_keys(config('tur.bagian_foto'))),
            'foto' => 'required|array|max:10',
            'foto.*' => 'file|mimes:jpg,jpeg,png,webp|max:15360',
            'keterangan' => 'nullable|string|max:190',
        ], [
            'foto.required' => 'Pilih minimal satu foto.',
            'foto.max' => 'Maksimal 10 foto sekali unggah.',
            'foto.*.max' => 'Foto ke-:position lebih dari 15 MB.',
            'foto.*.mimes' => 'Foto ke-:position bukan JPG, PNG, atau WebP.',
            'foto.*.file' => 'Foto ke-:position gagal diunggah.',
            'foto.*.uploaded' => 'Foto ke-:position gagal diunggah; ukurannya mungkin melebihi batas server ('.ini_get('upload_max_filesize').').',
        ]);

        $n = 0;
        $gagal = [];
        foreach ($r->file('foto') as $file) {
            $nama = $file->getClientOriginalName();
            $hasil = null;
            try {
                $hasil = FotoService::simpan($file->getRealPath());
                Foto::create($hasil + [
                    'bagian' => $r->bagian,
                    'keterangan' => $r->keterangan ?? '',
                    'urutan' => (Foto::where('bagian', $r->bagian)->max('urutan') ?? 0) + 1,
                ]);
                $n++;
            } catch (RuntimeException $e) {
                $gagal[] = "{$nama}: {$e->getMessage()}";
            } catch (Throwable $e) {
                report($e);
                if ($hasil) {
                    FotoService::hapus($hasil['file']);
                }
                $gagal[] = "{$nama}: terjadi kesalahan tak terduga saat menyimpan foto. Coba lagi, atau hubungi pengelola teknis.";
            }
        }

        if (! $gagal) {
            return back()->with('ok', "$n foto diunggah dan diubah otomatis ke WebP.");
        }
        $res = back()->withErrors(['foto' => $gagal])->withInput($r->except('foto'));

        return $n ? $res->with('ok', "$n foto berhasil diunggah, ".count($gagal).' gagal (lihat di bawah).') : $res;
    }

    public function update(Request $r, Foto $foto)
    {
        $foto->update($r->validate([
            'bagian' => 'required|in:'.implode(',', array_keys(config('tur.bagian_foto'))),
            'keterangan' => 'nullable|string|max:190',
            'urutan' => 'nullable|integer|min:0',
        ]) + ['keterangan' => '', 'urutan' => 0]);

        return back()->with('ok', 'Foto diperbarui.');
    }

    public function destroy(Foto $foto)
    {
        FotoService::hapus($foto->file);
        $foto->delete();

        return back()->with('ok', 'Foto dihapus.');
    }
}
