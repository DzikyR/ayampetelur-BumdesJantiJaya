@php($judul = 'Data Unit · '.$s['unit_nama'].' · '.$s['bumdes_nama'])
@php($N = fn ($x) => \App\Support\Konten::n($x))
@include('tur._kepala')
<main class="w">
<section class="b"><div class="ke">Untuk akademisi &amp; instansi</div><h1 style="color:var(--pd);font-size:1.6rem">Data Unit Peternakan Ayam Petelur</h1>
<p>Ringkasan data teknis {{ $s['unit_nama'] }} {{ $s['bumdes_nama'] }}. @if($diperbarui)Terakhir diperbarui <b>{{ $diperbarui }}</b>.@endif</p>
<p><a href="{{ url('/') }}">← Kembali ke tur</a> · <a href="{{ url('/data.json') }}">Unduh data (JSON)</a></p>

<h2 style="margin-top:20px">Populasi per kandang</h2>
<table><thead><tr><th>Kandang</th><th>Populasi (ekor)</th><th>Status</th><th>Kolam</th></tr></thead><tbody>
@foreach($kandang as $k)<tr><td>{{ $k->nama }}@if($k->catatan)<br><small>{{ $k->catatan }}</small>@endif</td><td>{{ $N($k->populasi) }}</td><td>{{ config('tur.status_kandang')[$k->status] ?? '–' }}</td><td>{{ $k->kolam ?: '–' }}</td></tr>@endforeach
<tr><td><b>Total</b></td><td><b>{{ $N($total) }}</b></td><td colspan="2"></td></tr></tbody></table>

<h2 style="margin-top:20px">Produksi</h2>
<table><tbody>
<tr><th>Produksi telur harian</th><td>±{{ $N($kg) }} kg ({{ $s['produksi_catatan'] }})</td></tr>
<tr><th>Konversi butir per kg</th><td>{{ $angka['butir_per_kg'] }} butir</td></tr>
<tr><th>Perkiraan butir per hari</th><td>{{ $angka['butir_harian'] }} butir</td></tr>
<tr><th>Hen-day production (perkiraan)</th><td>@if($hdp){{ $hdp[0] }}–{{ $hdp[1] }}% dari {{ $N($produktif) }} ekor kandang yang berstatus bertelur @else Belum bisa dihitung. Status kandang yang bertelur belum diisi pengelola. @endif</td></tr>
@if($s['jumlah_karyawan'])<tr><th>Jumlah karyawan</th><td>{{ $s['jumlah_karyawan'] }} orang</td></tr>@endif
</tbody></table>
<p class="info"><b>Cara hitung.</b> Butir per hari = produksi (kg) × butir per kg. Hen-day production (HDP) = butir per hari ÷ jumlah ayam di kandang yang sedang bertelur × 100%. Angka ini perkiraan dari data timbangan, bukan hasil hitung butir harian.</p>

<h2 style="margin-top:20px">Parameter teknis</h2>
<table><tbody>
@foreach(['strain' => 'Strain ayam', 'umur_datang' => 'Umur ayam datang', 'umur_afkir' => 'Umur afkir', 'pakan_racikan' => 'Bahan pakan racikan', 'jumlah_kolam' => 'Jumlah kolam patin', 'ukuran_kolam' => 'Ukuran kolam', 'panen_patin' => 'Siklus panen patin'] as $k => $l)
<tr><th>{{ $l }}</th><td>{{ $s[$k] !== '' ? $s[$k] : 'Belum tersedia' }}</td></tr>@endforeach
@foreach($kolam as $nama => $ks)<tr><th>{{ $nama }}</th><td>Di bawah {{ $ks->pluck('nama')->join(', ', ' dan ') }} ({{ $N($ks->sum('populasi')) }} ekor)</td></tr>@endforeach
</tbody></table>

<h2 style="margin-top:20px">Catatan</h2>
<p>{!! \App\Support\Konten::isi($s['catatan_data'], $angka) !!}</p>
<p class="info"><b>Saran sitasi:</b> {{ $s['bumdes_nama'] }} &amp; {{ $s['kampus_nama'] }} ({{ now()->year }}). <i>Data {{ $s['unit_nama'] }}</i>. Diakses dari {{ url('/data') }}.</p>
@if($s['kontak_email'] || $s['kontak_wa'])<p>Permintaan data lebih rinci atau izin penelitian: @if($s['kontak_email'])<a href="mailto:{{ $s['kontak_email'] }}">{{ $s['kontak_email'] }}</a>@endif @if($s['kontak_wa']) · <a href="https://wa.me/{{ \App\Support\Tema::wa($s['kontak_wa']) }}">WhatsApp {{ $s['kontak_nama'] }}</a>@endif</p>@endif
</section></main>
@include('tur._kaki')
