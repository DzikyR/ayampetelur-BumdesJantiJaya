<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * CRUD sederhana untuk tabel konten. Subkelas cukup mendefinisikan
 * model, judul, kolom daftar, dan field formulir.
 */
abstract class CrudController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;
    protected string $rute;
    protected string $judul;
    protected string $bantuan = '';

    /** @return array<string, array{label:string,tipe:string,opsi?:array,aturan:string,bantuan?:string}> */
    abstract protected function field(): array;

    /** @return array<string,string> kolom => label */
    abstract protected function kolom(): array;

    protected function urut($q)
    {
        return $q->orderBy('urutan')->orderBy('id');
    }

    public function index(Request $r)
    {
        $q = $this->model::query();
        if ($r->filled('grup') && $this->kolomFilter()) {
            $q->where($this->kolomFilter(), $r->grup);
        }

        return view('admin.daftar', [
            'judul' => $this->judul, 'rute' => $this->rute, 'bantuan' => $this->bantuan,
            'kolom' => $this->kolom(), 'field' => $this->field(), 'filter' => $this->kolomFilter(),
            'baris' => $this->urut($q)->get(),
        ]);
    }

    protected function kolomFilter(): ?string
    {
        return null;
    }

    public function create(Request $r)
    {
        $m = new $this->model;
        if ($this->kolomFilter() && $r->filled('grup')) {
            $m->{$this->kolomFilter()} = $r->grup;
        }
        $m->urutan = ($this->model::max('urutan') ?? 0) + 1;

        return $this->form($m);
    }

    public function edit(int $id)
    {
        return $this->form($this->model::findOrFail($id));
    }

    public function store(Request $r)
    {
        $this->model::create($this->validasi($r));

        return redirect()->route($this->rute.'.index', $this->filterQuery($r))->with('ok', 'Data tersimpan.');
    }

    public function update(Request $r, int $id)
    {
        $this->model::findOrFail($id)->update($this->validasi($r));

        return redirect()->route($this->rute.'.index', $this->filterQuery($r))->with('ok', 'Perubahan tersimpan.');
    }

    public function destroy(int $id)
    {
        $this->model::findOrFail($id)->delete();

        return back()->with('ok', 'Data dihapus.');
    }

    protected function form(Model $m)
    {
        return view('admin.form', ['judul' => $this->judul, 'rute' => $this->rute, 'field' => $this->field(), 'm' => $m]);
    }

    protected function validasi(Request $r): array
    {
        $aturan = collect($this->field())->map(fn ($f) => $f['aturan'])->all();
        $data = $r->validate($aturan);
        foreach ($this->field() as $k => $f) {
            if ($f['tipe'] === 'centang') {
                $data[$k] = $r->boolean($k);
            }
            if (array_key_exists($k, $data) && $data[$k] === null) {
                $data[$k] = $f['tipe'] === 'angka' ? 0 : '';
            }
        }

        return $data;
    }

    private function filterQuery(Request $r): array
    {
        $f = $this->kolomFilter();

        return $f && $r->filled($f) ? ['grup' => $r->input($f)] : [];
    }
}
