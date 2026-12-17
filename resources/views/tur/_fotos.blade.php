@php($daftar = $foto[$bagian] ?? collect())
@if($daftar->count() === 1)
@include('tur._foto', ['f' => $daftar->first()])
@elseif($daftar->count() > 1)
<div class="gal">@foreach($daftar as $f)@include('tur._foto', ['f' => $f])@endforeach</div>
@endif
