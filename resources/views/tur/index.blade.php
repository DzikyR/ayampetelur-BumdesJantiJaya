@php
$judul = $s['seo_judul'] ?: $s['unit_nama'].' · '.$s['bumdes_nama'];
$bagian = ['sekilas' => 'Sekilas Unit', 'perjalanan' => 'Perjalanan Ayam', 'pakan' => 'Dapur Pakan', 'kandang' => 'Kandang & Biosekuriti', 'kolam' => 'Sistem Kolam Patin', 'pasar' => 'Kandang ke Pasar', 'faq' => 'Tanya Jawab', 'kontak' => 'Kolaborasi & Kontak'];
$bagian = array_filter($bagian, fn ($n, $k) => $k === 'kontak' || ($s['tampil_'.$k] ?? '1') === '1', ARRAY_FILTER_USE_BOTH);
$kunci = array_keys($bagian);
$no = fn ($k) => array_search($k, $kunci) + 1;
$isi = fn ($t) => \App\Support\Konten::isi($t, $angka);
$t = fn ($g) => $tahap[$g] ?? collect();
@endphp
@include('tur._kepala')
<div class="hero"><div class="w">
<div class="kicker">Tur Mandiri · {{ $s['unit_nama'] }}</div>
<h1>{{ $s['hero_judul'] }}</h1>
<p>{!! $isi($s['hero_sub']) !!}</p>
<ul class="chips"><li>{{ count($bagian) }} bagian</li><li>±10 menit baca</li><li>Bisa dibuka tanpa sinyal</li></ul>
<div class="card">@include('tur._diagram')
<ol class="leg">
<li><span class="no">1</span><span><b>Ayam makan</b> pakan racikan di kandang baterai yang dibangun panggung.</span></li>
<li><span class="no">2</span><span><b>Sisa pakan dan kotoran jatuh</b> melalui lantai kandang langsung ke kolam.</span></li>
<li><span class="no">3</span><span>Di kolam, sisa itu <b>menjadi pakan alami</b> bagi ikan.</span></li>
<li><span class="no">4</span><span><b>Ikan patin tumbuh</b> dengan biaya pakan yang lebih hemat.</span></li>
</ol>
<div class="hasil">Hasilnya: satu lahan, dua panen, yaitu telur ayam dan ikan patin.</div></div>
@if($s['tampil_etika'] === '1' && trim($s['etika']) !== '')<div class="etika"><b>Sebelum mulai, mohon:</b><ul>@foreach(preg_split('/\r?\n/', trim($s['etika'])) as $baris)@if(trim($baris) !== '')<li>{{ trim($baris) }}</li>@endif @endforeach</ul></div>@endif
<a class="btn" href="#{{ $kunci[0] }}">Mulai tur ↓</a>
</div></div>
<nav class="nav" aria-label="Bagian tur"><div class="w">@foreach($bagian as $id => $nama)<a href="#{{ $id }}"><i>{{ $loop->iteration }}</i>{{ $nama }}</a>@endforeach</div></nav>
<main class="w">
@php($lanjut = function ($k) use ($bagian, $kunci, $no) { $i = $no($k); if (! isset($kunci[$i])) return ''; $n = $kunci[$i]; return '<a class="lanjut" href="#'.$n.'"><small>Lanjut ke bagian '.($i + 1).'</small>'.e($bagian[$n]).' ↓</a>'; })

@if(isset($bagian['sekilas']))
<section class="b" id="sekilas"><div class="ke">Bagian {{ $no('sekilas') }} dari {{ count($bagian) }}</div><h2>Sekilas Unit</h2>
<p>{{ $s['unit_nama'] }} dikelola oleh {{ $s['bumdes_nama'] }}@if($s['alamat']), {{ $s['alamat'] }}@endif. Ayam dipelihara di kandang baterai yang dibangun panggung di atas kolam ikan patin.</p>
<div class="stat">
<div><b>{{ $angka['total_ayam'] }}</b><span>ekor ayam petelur</span></div>
<div><b>{{ $angka['jumlah_kandang'] }}</b><span>kandang</span></div>
<div class="lebar"><b>±{{ $angka['produksi_kg'] }} kg</b><span>telur per hari, kira-kira {{ $angka['butir_harian'] }} butir ({{ $s['produksi_catatan'] }})</span></div>
@if($s['jumlah_kolam'])<div><b>{{ $s['jumlah_kolam'] }}</b><span>kolam ikan patin</span></div>@endif
@if($s['jumlah_karyawan'])<div><b>{{ $s['jumlah_karyawan'] }}</b><span>karyawan</span></div>@endif
</div>
@if($kandang->count())
<table><thead><tr><th>Kandang</th><th>Populasi</th><th>Kolam di bawahnya</th></tr></thead><tbody>
@php($maks = max(1, $kandang->max('populasi')))
@foreach($kandang as $k)<tr><td><b>{{ $k->nama }}</b>@if($k->status)<br><small>{{ config('tur.status_kandang')[$k->status] ?? '' }}</small>@endif</td><td>{{ \App\Support\Konten::n($k->populasi) }} ekor<div class="bar"><i style="width:{{ round($k->populasi / $maks * 100) }}%"></i></div></td><td>{{ $k->kolam ?: '–' }}</td></tr>@endforeach
</tbody></table>@endif
<p class="info">1 kg telur berisi sekitar {{ $angka['butir_per_kg'] }} butir. Telur dijual per kilogram, bukan per butir.</p>
@include('tur._fotos', ['bagian' => 'sekilas'])
{!! $lanjut('sekilas') !!}</section>
@endif

@if(isset($bagian['perjalanan']))
<section class="b" id="perjalanan"><div class="ke">Bagian {{ $no('perjalanan') }} dari {{ count($bagian) }}</div><h2>Perjalanan Ayam</h2>
<p>Ayam tidak dibesarkan dari anak ayam di sini. Ayam datang sebagai <b>pullet</b> (ayam dara) berumur {{ $s['umur_datang'] }}@if($s['strain']), jenis {{ $s['strain'] }}@endif.</p>
<ol class="tl">@foreach($t('perjalanan') as $x)<li>@if($x->label)<span class="lab">{!! $isi($x->label) !!}</span>@endif<h3>{{ $x->judul }}</h3><div>{!! $isi($x->isi) !!}</div></li>@endforeach</ol>
@include('tur._fotos', ['bagian' => 'perjalanan'])
{!! $lanjut('perjalanan') !!}</section>
@endif

@if(isset($bagian['pakan']))
<section class="b" id="pakan"><div class="ke">Bagian {{ $no('pakan') }} dari {{ count($bagian) }}</div><h2>Dapur Pakan</h2>
<p>Pakan adalah biaya terbesar peternakan ayam petelur. Di sini pakan diracik dari <b>{{ $s['pakan_racikan'] }}</b>.</p>
<div class="grid">@foreach($t('pakan') as $x)<div>@if($x->label)<span class="lab">{!! $isi($x->label) !!}</span>@endif<h3>{{ $x->judul }}</h3><div>{!! $isi($x->isi) !!}</div></div>@endforeach</div>
@include('tur._fotos', ['bagian' => 'pakan'])
{!! $lanjut('pakan') !!}</section>
@endif

@if(isset($bagian['kandang']))
<section class="b" id="kandang"><div class="ke">Bagian {{ $no('kandang') }} dari {{ count($bagian) }}</div><h2>Kandang &amp; Biosekuriti</h2>
<div class="awas"><b>Selain karyawan dilarang masuk kandang.</b> Aturan ini menjaga ayam dari penyakit yang bisa terbawa dari luar lewat sepatu, pakaian, atau tangan.</div>
<div class="grid">@foreach($t('kandang') as $x)<div>@if($x->label)<span class="lab">{!! $isi($x->label) !!}</span>@endif<h3>{{ $x->judul }}</h3><div>{!! $isi($x->isi) !!}</div></div>@endforeach</div>
@include('tur._fotos', ['bagian' => 'kandang'])
{!! $lanjut('kandang') !!}</section>
@endif

@if(isset($bagian['kolam']))
<section class="b" id="kolam"><div class="ke">Bagian {{ $no('kolam') }} dari {{ count($bagian) }}</div><h2>Sistem Kolam Patin</h2>
<p>Inilah ciri khas unit ini: kandang ayam dibangun panggung tepat di atas kolam ikan patin, sehingga limbah kandang tidak terbuang percuma.</p>
<div class="card"><svg class="dg" viewBox="0 0 400 270" aria-hidden="true"><use href="#dgg"/></svg></div>
@php($kl = $t('kolam')->groupBy(fn ($x) => $x->label ?: 'Alur'))
@foreach($kl as $label => $daftar)
<h3 style="margin-top:18px">{{ $label }}</h3>
@if($label === 'Alur')<ol class="alur">@foreach($daftar as $x)<li><b>{{ $x->judul }}</b><br>{!! $isi($x->isi) !!}</li>@endforeach</ol>
@else<div class="grid">@foreach($daftar as $x)<div><h3>{{ $x->judul }}</h3><div>{!! $isi($x->isi) !!}</div></div>@endforeach</div>@endif
@endforeach
@if($kolam->count())<table><thead><tr><th>Kolam</th><th>Menerima limbah dari</th></tr></thead><tbody>@foreach($kolam as $nama => $ks)<tr><td><b>{{ $nama }}</b></td><td>{{ $ks->pluck('nama')->join(', ', ' dan ') }} ({{ \App\Support\Konten::n($ks->sum('populasi')) }} ekor)</td></tr>@endforeach</tbody></table>@endif
@if($s['ukuran_kolam'] || $s['panen_patin'])<p class="info">@if($s['ukuran_kolam'])Ukuran kolam: {{ $s['ukuran_kolam'] }}. @endif @if($s['panen_patin'])Panen patin: {{ $s['panen_patin'] }}.@endif</p>@endif
@include('tur._fotos', ['bagian' => 'kolam'])
{!! $lanjut('kolam') !!}</section>
@endif

@if(isset($bagian['pasar']))
<section class="b" id="pasar"><div class="ke">Bagian {{ $no('pasar') }} dari {{ count($bagian) }}</div><h2>Dari Kandang ke Pasar</h2>
<ol class="alur">@foreach($t('pasar') as $x)<li><b>{{ $x->judul }}</b>@if($x->label) <span class="lab">{!! $isi($x->label) !!}</span>@endif<br>{!! $isi($x->isi) !!}</li>@endforeach</ol>
@include('tur._fotos', ['bagian' => 'pasar'])
{!! $lanjut('pasar') !!}</section>
@endif

@if(isset($bagian['faq']))
<section class="b" id="faq"><div class="ke">Bagian {{ $no('faq') }} dari {{ count($bagian) }}</div><h2>Tanya Jawab</h2>
<p>Pertanyaan yang paling sering diajukan pengunjung. Ketuk pertanyaan untuk melihat jawabannya.</p>
@foreach(config('tur.kategori_faq') as $kk => $kn)@if(isset($faq[$kk]))<div class="kat">{{ $kn }}</div>
@foreach($faq[$kk] as $q)<details><summary>{{ $q->pertanyaan }}</summary><div>{!! $isi($q->jawaban) !!}</div></details>@endforeach
@endif @endforeach
@if($t('istilah')->count())<h3 style="margin-top:22px">Kamus Istilah</h3><dl>@foreach($t('istilah') as $x)<dt>{{ $x->judul }}</dt><dd>{!! $isi($x->isi) !!}</dd>@endforeach</dl>@endif
{!! $lanjut('faq') !!}</section>
@endif

<section class="b kontak" id="kontak"><div class="ke">Bagian {{ $no('kontak') }} dari {{ count($bagian) }}</div><h2>Kolaborasi &amp; Kontak</h2>
@include('tur._kolab')
<p>{!! $isi($s['kolaborasi']) !!}</p>
@if($s['jam_kunjungan'])<p class="info"><b>Jam kunjungan:</b> {{ $s['jam_kunjungan'] }}</p>@endif
@if($s['kontak_wa'])<a class="k" href="https://wa.me/{{ \App\Support\Tema::wa($s['kontak_wa']) }}@if($s['pesan_wa'])?text={{ rawurlencode($s['pesan_wa']) }}@endif">💬 WhatsApp {{ $s['kontak_nama'] ?: 'pengelola' }}</a>@endif
@if($s['kontak_telp'])<a class="k" href="tel:{{ preg_replace('/[^\d+]/', '', $s['kontak_telp']) }}">📞 {{ $s['kontak_telp'] }}</a>@endif
@if($s['kontak_email'])<a class="k" href="mailto:{{ $s['kontak_email'] }}">✉️ {{ $s['kontak_email'] }}</a>@endif
@if($s['maps_url'])<a class="k" href="{{ $s['maps_url'] }}" rel="noopener" target="_blank">📍 Lihat lokasi di Google Maps</a>@endif
@if($s['alamat_lengkap'])<p class="info"><b>Alamat:</b><br>{!! nl2br(e($s['alamat_lengkap'])) !!}</p>@endif
@if($s['tampil_data'] === '1')<a class="k" href="{{ url('/data') }}">📊 Data untuk akademisi &amp; instansi</a>@endif
@include('tur._sosial')
@php($tautan = rtrim(config('tur.url_publik') ?: url('/'), '/'))
<button class="k" type="button" id="bagi" aria-haspopup="dialog">🔗 Bagikan halaman ini</button>
<dialog id="bagikan" class="bagi" aria-labelledby="bagi-j" data-url="{{ $tautan }}" data-teks="{{ $s['teks_bagikan'] }}">
<div class="bagi-kepala"><h3 id="bagi-j">Bagikan tur ini</h3><button type="button" class="tutup" data-tutup aria-label="Tutup">×</button></div>
@include('tur._kolab', ['tinggi' => 34])
@if($s['teks_bagikan'])<p class="bagi-info">{{ $s['teks_bagikan'] }}</p>@endif
<figure class="qr-bingkai">{!! \App\Support\Qr::svg($tautan) !!}<figcaption>Pindai dengan kamera HP untuk membuka tur</figcaption></figure>
<p class="tautan">{{ preg_replace('#^https?://#', '', $tautan) }}</p>
<a class="k wa" href="https://wa.me/?text={{ rawurlencode(trim($s['teks_bagikan']."\n".$tautan)) }}" target="_blank" rel="noopener">💬 Bagikan ke WhatsApp</a>
<button type="button" class="k" id="salin">📋 Salin tautan</button>
<button type="button" class="k" id="lain" hidden>📤 Bagikan lewat aplikasi lain</button>
<button type="button" class="k" id="unduhqr">⬇️ Unduh QR code (untuk dicetak)</button>
</dialog>
@if($s['penutup'])<p style="margin-top:16px">{{ $s['penutup'] }}</p>@endif
</section>
</main>
@include('tur._kaki')
