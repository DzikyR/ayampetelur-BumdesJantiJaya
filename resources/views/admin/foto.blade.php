@extends('admin._layout', ['judul' => 'Foto'])
@section('galat_di_kolom', '1')
@section('isi')
<h1>Foto</h1>
<form class="kartu" method="post" action="{{ route('admin.foto.store') }}" enctype="multipart/form-data">@csrf
<h2 style="margin-top:0">Unggah foto baru</h2>
<label for="bagian">Tampilkan di bagian</label><select id="bagian" name="bagian">@foreach(config('tur.bagian_foto') as $k => $n)<option value="{{ $k }}" @selected(old('bagian') === $k)>{{ $n }}</option>@endforeach</select>
@error('bagian')<div class="galat">{{ $message }}</div>@enderror
<label for="foto">Pilih foto (boleh beberapa sekaligus, maks. 10)</label><input id="foto" type="file" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple required data-gambar="foto" data-maks-kb="{{ \App\Support\FotoService::batasKb(15360) }}" data-maks-total-kb="{{ intdiv(\App\Support\FotoService::bytes(ini_get('post_max_size')), 1024) }}" data-maks-jumlah="10">
@foreach(array_merge($errors->get('foto'), \Illuminate\Support\Arr::flatten($errors->get('foto.*'))) as $m)<div class="galat">{{ $m }}</div>@endforeach
<label for="keterangan">Keterangan foto</label><input id="keterangan" type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Misalnya: Lorong kandang 2 tampak dari depan">
@error('keterangan')<div class="galat">{{ $message }}</div>@enderror
<div class="bantu">Foto dari HP boleh langsung diunggah. Setelah memilih, tiap foto bisa dilihat pratinjaunya dan dipotong (crop). Sistem memperkecilnya ke lebar 800 px dan 480 px dalam format WebP (biasanya 40–90 KB).</div>
<p><button class="btn">Unggah</button></p></form>
@foreach(config('tur.bagian_foto') as $bk => $bn)@php($daftar = $foto->where('bagian', $bk))
<h2>{{ $bn }} ({{ $daftar->count() }})</h2>
@if($daftar->isEmpty())<p class="bantu">Belum ada foto.</p>@endif
<div class="fotos">@foreach($daftar as $f)<div class="kartu" style="padding:10px"><img src="{{ asset('uploads/foto/'.$f->file.'-480.webp') }}" alt="" loading="lazy">
<form method="post" action="{{ route('admin.foto.update', $f) }}">@csrf @method('put')
<input type="text" name="keterangan" value="{{ $f->keterangan }}" placeholder="Keterangan" style="margin-top:6px">
<div style="display:flex;gap:6px;margin-top:6px"><select name="bagian">@foreach(config('tur.bagian_foto') as $k => $n)<option value="{{ $k }}" @selected($f->bagian === $k)>{{ $n }}</option>@endforeach</select><input type="number" name="urutan" value="{{ $f->urutan }}" style="width:70px" title="Urutan"></div>
<div class="aksi" style="margin-top:6px"><button class="btn s">Simpan</button><span class="bantu">{{ $f->ukuran_kb }} KB</span></div></form>
<form method="post" action="{{ route('admin.foto.destroy', $f) }}" onsubmit="return confirm('Hapus foto ini?')" style="margin-top:6px">@csrf @method('delete')<button class="btn s m">Hapus</button></form></div>@endforeach</div>
@endforeach
@endsection
