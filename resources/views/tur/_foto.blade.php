@php($u = asset('uploads/foto/'.$f->file))
<figure><img src="{{ $u }}-800.webp" srcset="{{ $u }}-480.webp 480w, {{ $u }}-800.webp 800w" sizes="(min-width:720px) 690px, 92vw" width="{{ $f->lebar }}" height="{{ $f->tinggi }}" loading="lazy" decoding="async" alt="{{ $f->keterangan }}">
@if($f->keterangan)<figcaption>{{ $f->keterangan }}</figcaption>@endif</figure>
