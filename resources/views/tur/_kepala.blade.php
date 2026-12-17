<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $judul }}</title>@if($s['seo_deskripsi'])<meta property="og:title" content="{{ $judul }}"><meta property="og:description" content="{{ $s['seo_deskripsi'] }}">@endif
<meta name="description" content="{{ $s['seo_deskripsi'] }}">
<meta name="theme-color" content="{{ \App\Support\Tema::hex($s['warna_kepala'], '#0c2e3e') }}">@if($s['favicon'])<link rel="icon" href="{{ asset('uploads/foto/'.$s['favicon']) }}">@else<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='7' fill='{{ rawurlencode(\App\Support\Tema::hex($s['warna_utama'], '#1b5f7c')) }}'/%3E%3Cellipse cx='16' cy='17' rx='8' ry='10' fill='{{ rawurlencode(\App\Support\Tema::hex($s['warna_aksen'], '#f5b800')) }}'/%3E%3C/svg%3E">@endif
<script>try{localStorage.besar&&document.documentElement.classList.add('besar')}catch(e){}</script>
@include('tur._css')</head><body>
<header class="top"><div class="w"><div class="lg">
@if($s['logo_tsu'])<img src="{{ asset('uploads/foto/'.$s['logo_tsu']) }}" alt="{{ $s['kampus_nama'] }}" height="40">@else<span class="bd">{{ $s['kampus_singkat'] }}</span>@endif
@if($s['logo_bumdes'])<img src="{{ asset('uploads/foto/'.$s['logo_bumdes']) }}" alt="{{ $s['bumdes_nama'] }}" height="40">@else<span class="bd">{{ $s['bumdes_nama'] }}</span>@endif
</div><button class="tg" id="aa" type="button" aria-label="Perbesar tulisan">A+</button></div></header>
