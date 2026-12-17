@php($sos = array_filter(['Instagram' => $s['instagram'], 'Facebook' => $s['facebook'], 'YouTube' => $s['youtube'], 'TikTok' => $s['tiktok'], 'Situs web' => $s['web_url']]))
@if($sos)<div class="sos">@foreach($sos as $n => $u)<a href="{{ $u }}" rel="noopener" target="_blank">{{ $n }}</a>@endforeach</div>@endif
