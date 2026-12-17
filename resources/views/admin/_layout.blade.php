<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex"><title>{{ $judul ?? 'Admin' }} · Admin Tur Ayam Petelur</title>
<style>
{!! \App\Support\Tema::css(\App\Models\Pengaturan::semua()) !!}
*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;background:var(--bg);color:#1c2a31}
a{color:var(--p)}header{background:var(--pk);color:#fff}header .w{display:flex;flex-wrap:wrap;gap:4px 14px;align-items:center;padding:10px 16px}
header b{color:var(--y);margin-right:auto}header a{color:#fff;text-decoration:none;font-size:14px;padding:4px 0}header a.on{border-bottom:2px solid var(--y)}
header form{margin:0}header button{background:none;border:1px solid #ffffff55;color:#fff;border-radius:6px;padding:3px 8px;cursor:pointer}
.w{max-width:960px;margin:0 auto}main{padding:16px}h1{font-size:22px;color:var(--pd);margin:8px 0 12px}h2{font-size:17px;color:var(--pd);margin:22px 0 8px}
.kartu{background:#fff;border-radius:12px;padding:16px;margin-bottom:14px;box-shadow:0 1px 4px #0001}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:10px;overflow:hidden}th,td{padding:8px 10px;border-bottom:1px solid var(--l);text-align:left;vertical-align:top}th{background:var(--pd);color:#fff;font-weight:600;font-size:13px}
label{display:block;font-weight:600;margin:12px 0 4px}input[type=text],input[type=email],input[type=password],input[type=number],input[type=url],select,textarea{width:100%;padding:9px 10px;border:1px solid #b9c7cd;border-radius:8px;font:inherit;background:#fff}textarea{min-height:110px}
.bantu{font-size:13px;color:#5b6b73;margin-top:3px}.btn{display:inline-block;background:var(--p);color:#fff;border:0;border-radius:8px;padding:9px 16px;font:inherit;font-weight:600;text-decoration:none;cursor:pointer}
.btn.k{background:var(--y);color:var(--yt)}
.warna{display:flex;gap:10px;align-items:center}.warna input{width:56px;height:40px;border:1px solid #b9c7cd;border-radius:8px;padding:2px;background:#fff}.btn.m{background:#c0392b}.btn.s{padding:5px 10px;font-size:13px}.aksi{display:flex;gap:6px;flex-wrap:wrap}.aksi form{margin:0}
.ok{background:#e3f4e8;border-left:4px solid #2e8b57;padding:10px 12px;border-radius:8px;margin-bottom:12px}.err{background:#fdecea;border-left:4px solid #c0392b;padding:10px 12px;border-radius:8px;margin-bottom:12px}
.angka{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px}.angka a{background:#fff;border-radius:12px;padding:14px;text-decoration:none;border-left:5px solid var(--y)}.angka b{display:block;font-size:26px;color:var(--pd)}
.filter{display:flex;gap:6px;flex-wrap:wrap;margin:0 0 12px}.filter a{background:#fff;border-radius:99px;padding:4px 12px;text-decoration:none;font-size:13px}.filter a.on{background:var(--p);color:#fff}
.fotos{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:12px}.fotos img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:8px}
.cek{display:flex;gap:8px;align-items:center;font-weight:600;margin-top:12px}
.sandi{position:relative}.sandi input{padding-right:44px}.sandi button{position:absolute;top:0;right:0;width:42px;height:100%;display:flex;align-items:center;justify-content:center;background:none;border:0;color:#5b6b73;cursor:pointer;border-radius:0 8px 8px 0}.sandi button:hover,.sandi button[aria-pressed=true]{color:var(--p)}.sandi svg{width:20px;height:20px}input::-ms-reveal{display:none}
</style></head><body>
@auth<header><div class="w"><b>Admin Tur Ayam Petelur</b>
@foreach(['admin.beranda' => 'Beranda', 'admin.pengaturan' => 'Pengaturan', 'admin.kandang.index' => 'Kandang', 'admin.tahapan.index' => 'Isi Tur', 'admin.faq.index' => 'FAQ', 'admin.foto.index' => 'Foto', 'admin.pengguna' => 'Pengelola'] as $r => $n)<a href="{{ route($r) }}" class="{{ request()->routeIs(str_replace('.index', '.*', $r)) ? 'on' : '' }}">{{ $n }}</a>@endforeach
<a href="{{ url('/') }}" target="_blank">Lihat situs ↗</a><form method="post" action="{{ route('admin.keluar') }}">@csrf<button>Keluar</button></form></div></header>@endauth
<main class="w">
@if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="err">@hasSection('galat_di_kolom')Ada yang perlu diperhatikan. Lihat pesan merah di bawah kolomnya.@else @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach @endif</div>@endif
@yield('isi')
</main>
@include('admin._unggah')
<script>
// tombol lihat/sembunyikan untuk setiap kolom kata sandi
(function(){var mata='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>',
tutup='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.4 10.4 0 0 1 12 19C5.5 19 2 12 2 12a18.5 18.5 0 0 1 5.1-5.9M9.9 5.2A9.6 9.6 0 0 1 12 5c6.5 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2M14.1 14.1a3 3 0 1 1-4.2-4.2M2 2l20 20"/></svg>';
document.querySelectorAll('input[type=password]').forEach(function(i){var s=document.createElement('div'),b=document.createElement('button');s.className='sandi';i.parentNode.insertBefore(s,i);s.appendChild(i);
b.type='button';b.innerHTML=mata;b.setAttribute('aria-label','Lihat kata sandi');b.setAttribute('aria-pressed','false');s.appendChild(b);
b.onclick=function(){var l=i.type=='password';i.type=l?'text':'password';b.innerHTML=l?tutup:mata;b.setAttribute('aria-label',l?'Sembunyikan kata sandi':'Lihat kata sandi');b.setAttribute('aria-pressed',l);i.focus()}})})();
</script></body></html>
