@extends('admin._layout', ['judul' => 'Pengaturan'])
@section('galat_di_kolom', '1')
@section('isi')
<h1>Pengaturan</h1>
<div class="filter">@foreach(array_keys($grup) as $g)<a href="{{ route('admin.pengaturan', ['tab' => \Illuminate\Support\Str::slug($g)]) }}" class="{{ $g === $tab ? 'on' : '' }}">{{ $g }}</a>@endforeach</div>
<p class="bantu">Kolom yang dikosongkan tidak ditampilkan di halaman tur. Pada teks panjang, tulis {total_ayam}, {produksi_kg}, {butir_harian}, atau {umur_datang} agar angka terisi otomatis.</p>
<form method="post" action="{{ route('admin.pengaturan') }}" enctype="multipart/form-data">@csrf @method('put')
<input type="hidden" name="tab" value="{{ $tab }}">
<div class="kartu"><h2 style="margin-top:0">{{ $tab }}</h2>
@foreach($isi as $k => $d)
@if($d['tipe'] === 'centang')<input type="hidden" name="{{ $k }}" value="0"><label class="cek"><input type="checkbox" name="{{ $k }}" value="1" @checked(old($k, $s[$k]) === '1')> {{ $d['label'] }}</label>
@else<label for="{{ $k }}">{{ $d['label'] }}</label>
@if($d['tipe'] === 'panjang')<textarea id="{{ $k }}" name="{{ $k }}">{{ old($k, $s[$k]) }}</textarea>
@elseif($d['tipe'] === 'gambar')@if($s[$k])<img src="{{ asset('uploads/foto/'.$s[$k]) }}" alt="" style="height:48px;background:#eee;border-radius:6px;padding:4px"><label class="cek" style="font-weight:400"><input type="checkbox" name="hapus_{{ $k }}" value="1"> Hapus gambar ini</label>@endif<input id="{{ $k }}" type="file" name="{{ $k }}" accept="image/png,image/jpeg,image/webp" data-gambar="{{ $k === 'favicon' ? 'favicon' : 'logo' }}" data-maks-kb="{{ \App\Support\FotoService::batasKb(5120) }}"><div class="bantu">{{ $k === 'favicon' ? 'Dipotong persegi (1:1).' : 'Disarankan PNG berlatar transparan.' }} Setelah memilih gambar, Anda bisa melihat pratinjau dan memotong (crop) gambarnya. Gambar besar diperkecil otomatis.</div>
@elseif($d['tipe'] === 'warna')<div class="warna"><input id="{{ $k }}" type="color" name="{{ $k }}" value="{{ old($k, $s[$k] ?: $d['awal']) }}" data-var="{{ $k }}"><code>{{ old($k, $s[$k] ?: $d['awal']) }}</code><span class="bantu">Awal: {{ $d['awal'] }}</span></div>
@else<input id="{{ $k }}" type="{{ ['angka' => 'number', 'url' => 'url'][$d['tipe']] ?? 'text' }}" @if($d['tipe'] === 'angka') step="any" @endif @if($d['tipe'] === 'url') placeholder="https://" @endif name="{{ $k }}" value="{{ old($k, $s[$k]) }}">@endif
@endif
@isset($d['bantuan'])<div class="bantu">{{ $d['bantuan'] }}</div>@endisset
@error($k)<div class="galat">{{ $message }}</div>@enderror
@endforeach</div>
@if($tab === 'Tampilan')
<div class="kartu"><h2 style="margin-top:0">Pratinjau warna</h2>
<div id="prv" style="border-radius:12px;overflow:hidden;border:1px solid #dde5e8">
<div data-c="warna_kepala" style="padding:10px 14px;color:#fff;font-weight:700">{{ $s['kampus_singkat'] }} · {{ $s['bumdes_nama'] }}</div>
<div data-c="warna_utama" style="padding:16px 14px;color:#fff"><div data-t="warna_aksen" style="font-weight:700;font-size:12px">TUR MANDIRI</div><div style="font-size:20px;font-weight:800">{{ $s['hero_judul'] }}</div><span data-c="warna_aksen" class="pv-btn" style="display:inline-block;margin-top:10px;padding:8px 14px;border-radius:10px;font-weight:800">Mulai tur ↓</span></div>
<div data-c="warna_latar" style="padding:14px"><div data-t="warna_gelap" style="font-size:18px;font-weight:800">Sekilas Unit</div><div style="background:#fff;border-radius:10px;padding:10px;margin-top:6px;border-left:5px solid" data-b="warna_aksen"><b data-t="warna_gelap" style="font-size:22px">4.000</b> ekor ayam</div></div>
</div><p class="bantu">Pratinjau berubah langsung saat warna dipilih. Klik Simpan untuk menerapkan ke situs.</p>
<label class="cek" style="font-weight:400"><input type="checkbox" name="reset_warna" value="1"> Kembalikan semua warna ke warna awal (identitas TSU)</label></div>
<script>
(function(){var f=document.querySelectorAll('input[type=color]');function terang(h){var r=parseInt(h.substr(1,2),16),g=parseInt(h.substr(3,2),16),b=parseInt(h.substr(5,2),16);return (.299*r+.587*g+.114*b)/255>.6}
function up(){var v={};f.forEach(function(i){v[i.dataset.var]=i.value;i.nextElementSibling.textContent=i.value});
document.querySelectorAll('#prv [data-c]').forEach(function(e){e.style.background=v[e.dataset.c]});document.querySelectorAll('#prv [data-t]').forEach(function(e){e.style.color=v[e.dataset.t]});document.querySelectorAll('#prv [data-b]').forEach(function(e){e.style.borderColor=v[e.dataset.b]});
document.querySelectorAll('#prv .pv-btn').forEach(function(e){e.style.color=terang(v.warna_aksen)?v.warna_kepala:'#fff'})}
f.forEach(function(i){i.addEventListener('input',up)});up()})();
</script>
@endif
<p><button class="btn">Simpan {{ $tab }}</button></p></form>
@endsection
