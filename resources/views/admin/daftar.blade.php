@extends('admin._layout')
@section('isi')
<h1>{{ $judul }}</h1>
@if($bantuan)<p class="bantu">{{ $bantuan }}</p>@endif
@if($filter)<div class="filter"><a href="{{ route($rute.'.index') }}" class="{{ request('grup') ? '' : 'on' }}">Semua</a>@foreach($field[$filter]['opsi'] as $k => $n)<a href="{{ route($rute.'.index', ['grup' => $k]) }}" class="{{ request('grup') === $k ? 'on' : '' }}">{{ $n }}</a>@endforeach</div>@endif
<p><a class="btn" href="{{ route($rute.'.create', request('grup') ? ['grup' => request('grup')] : []) }}">+ Tambah</a></p>
<table><thead><tr><th>#</th>@foreach($kolom as $n)<th>{{ $n }}</th>@endforeach<th></th></tr></thead><tbody>
@forelse($baris as $b)<tr><td>{{ $b->urutan }}</td>@foreach($kolom as $k => $n)<td>@php($v = $b->$k)
@if(isset($field[$k]['opsi'])){{ $field[$k]['opsi'][$v] ?? $v }}@elseif(is_bool($v)){{ $v ? 'Ya' : 'Tidak' }}@else{{ \Illuminate\Support\Str::limit((string) $v, 70) }}@endif</td>@endforeach
<td><div class="aksi"><a class="btn s" href="{{ route($rute.'.edit', $b->id) }}">Ubah</a><form method="post" action="{{ route($rute.'.destroy', $b->id) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('delete')<button class="btn s m">Hapus</button></form></div></td></tr>
@empty<tr><td colspan="9">Belum ada data.</td></tr>@endforelse
</tbody></table>
@endsection
