@extends('admin._layout', ['judul' => 'Pengelola'])
@section('isi')
<h1>Pengelola</h1>
<p class="bantu">Semua pengelola (dosen/mahasiswa TSU dan pengurus BUMDes) memiliki akses yang sama.</p>
<table><thead><tr><th>Nama</th><th>Email</th><th></th></tr></thead><tbody>
@foreach($pengguna as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>@unless($u->is(auth()->user()))<form method="post" action="{{ route('admin.pengguna.hapus', $u) }}" onsubmit="return confirm('Hapus akses {{ $u->name }}?')">@csrf @method('delete')<button class="btn s m">Hapus</button></form>@else<span class="bantu">Anda</span>@endunless</td></tr>@endforeach
</tbody></table>
<form class="kartu" method="post" action="{{ route('admin.pengguna') }}" style="margin-top:14px">@csrf<h2 style="margin-top:0">Tambah pengelola</h2>
<label for="name">Nama</label><input id="name" type="text" name="name" value="{{ old('name') }}" required>
<label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required>
<label for="password">Kata sandi awal (min. 8 karakter)</label><input id="password" type="password" name="password" required>
<p><button class="btn">Tambah</button></p></form>
<form class="kartu" method="post" action="{{ route('admin.pengguna.sandi') }}">@csrf @method('put')<h2 style="margin-top:0">Ganti kata sandi saya</h2>
<label for="sandi_lama">Kata sandi lama</label><input id="sandi_lama" type="password" name="sandi_lama" required>
<label for="pw">Kata sandi baru</label><input id="pw" type="password" name="password" required>
<label for="pw2">Ulangi kata sandi baru</label><input id="pw2" type="password" name="password_confirmation" required>
<p><button class="btn">Ganti</button></p></form>
@endsection
