@extends('admin._layout', ['judul' => 'Masuk'])
@section('isi')
<div class="kartu" style="max-width:380px;margin:40px auto"><h1>Masuk Pengelola</h1>
<form method="post" action="{{ route('admin.masuk') }}">@csrf
<label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
<label for="password">Kata sandi</label><input id="password" type="password" name="password" required>
<label class="cek"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
<p><button class="btn">Masuk</button></p></form></div>
@endsection
