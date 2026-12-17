@extends('admin._layout')
@section('isi')
<h1>{{ $m->exists ? 'Ubah' : 'Tambah' }} · {{ $judul }}</h1>
<form class="kartu" method="post" action="{{ $m->exists ? route($rute.'.update', $m->id) : route($rute.'.store') }}">@csrf @if($m->exists) @method('put') @endif
@foreach($field as $k => $f)@php($v = old($k, $m->$k))
@if($f['tipe'] === 'centang')<label class="cek"><input type="checkbox" name="{{ $k }}" value="1" @checked($m->exists ? $v : true)> {{ $f['label'] }}</label>
@else<label for="{{ $k }}">{{ $f['label'] }}</label>
@if($f['tipe'] === 'panjang')<textarea id="{{ $k }}" name="{{ $k }}">{{ $v }}</textarea>
@elseif($f['tipe'] === 'pilih')<select id="{{ $k }}" name="{{ $k }}">@foreach($f['opsi'] as $ok => $on)<option value="{{ $ok }}" @selected((string) $v === (string) $ok)>{{ $on }}</option>@endforeach</select>
@else<input id="{{ $k }}" type="{{ $f['tipe'] === 'angka' ? 'number' : 'text' }}" name="{{ $k }}" value="{{ $v }}">@endif
@endif
@isset($f['bantuan'])<div class="bantu">{{ $f['bantuan'] }}</div>@endisset
@endforeach
<p style="margin-top:16px"><button class="btn">Simpan</button> <a href="{{ route($rute.'.index') }}">Batal</a></p></form>
@endsection
