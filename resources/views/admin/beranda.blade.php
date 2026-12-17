@extends('admin._layout', ['judul' => 'Beranda'])
@section('isi')
<h1>Halo, {{ auth()->user()->name }}</h1>
<div class="angka">@foreach($jumlah as $n => [$j, $u])<a href="{{ $u }}"><b>{{ $j }}</b>{{ $n }}</a>@endforeach</div>
<div class="kartu" style="margin-top:14px"><h2 style="margin-top:0">Yang perlu dilakukan pengelola</h2>
<ol><li>Atur <a href="{{ route('admin.pengaturan', ['tab' => 'tampilan']) }}">logo dan warna</a>, lalu <a href="{{ route('admin.pengaturan', ['tab' => 'kontak']) }}">kontak, Google Maps, dan media sosial</a>.</li>
<li>Perbarui <a href="{{ route('admin.pengaturan', ['tab' => 'angka-produksi']) }}">angka produksi</a> bila ada perubahan (misalnya produksi per hari, jumlah karyawan).</li>
<li>Lengkapi <a href="{{ route('admin.pengaturan', ['tab' => 'data-teknis']) }}">data teknis</a> yang masih kosong: strain ayam, umur afkir, ukuran kolam, waktu panen patin.</li>
<li>Di <a href="{{ route('admin.pengaturan', ['tab' => 'lain-lain']) }}">Lain-lain</a>, Anda bisa menyembunyikan bagian tur, mengubah aturan kunjungan, teks kaki halaman, dan judul untuk mesin pencari.</li>
<li>Tandai status kandang yang sedang bertelur di menu <a href="{{ route('admin.kandang.index') }}">Kandang</a>.</li>
<li>Unggah foto dari HP di menu <a href="{{ route('admin.foto.index') }}">Foto</a>. Foto otomatis diperkecil dan diubah ke WebP.</li></ol>
<p class="bantu">Total ukuran foto di halaman tur: ±{{ $ukuranFoto }} KB (dimuat bertahap saat pengunjung menggulir).</p>
<form method="post" action="{{ route('admin.segarkan') }}">@csrf<button class="btn k">Segarkan cache halaman</button> <span class="bantu">Cache otomatis diperbarui setiap kali Anda menyimpan. Tombol ini hanya untuk berjaga-jaga.</span></form></div>
@endsection
