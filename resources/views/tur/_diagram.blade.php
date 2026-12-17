<svg class="dg" viewBox="0 0 400 270" role="img" aria-labelledby="dgt"><title id="dgt">Penampang kandang panggung di atas kolam ikan patin</title>
<defs>
<symbol id="ck" viewBox="-9 -11 19 17"><ellipse cx="0" cy="0" rx="7" ry="5.5" fill="#8b4a2b"/><path d="M-7-1-9-5-5-3z" fill="#6e3820"/><circle cx="5" cy="-5" r="3.4" fill="#a0582f"/><path d="M4-9h3l-1 2z" fill="#d7262e"/><path d="M8-5l2 1-2 1z" fill="#f5b800"/></symbol>
<symbol id="ik" viewBox="-20 -6 40 12"><path d="M-14 0C-8-6 8-6 14 0 8 6-8 6-14 0z" fill="#6f7f89"/><path d="M-13 0-20-6v12z" fill="#5d6c75"/><circle cx="9" cy="-1" r="1" fill="#fff"/><path d="M13 1l5 3M13 0l5-1" stroke="#5d6c75" stroke-width=".7"/></symbol>
<pattern id="kw" width="8" height="8" patternUnits="userSpaceOnUse"><path d="M0 0v8M0 0h8" stroke="#a99c86" stroke-width=".8" fill="none"/></pattern>
<linearGradient id="air" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#6aa9a6"/><stop offset="1" stop-color="#2f6f75"/></linearGradient>
</defs>
<g id="dgg"><rect width="400" height="270" fill="#e9f4f8"/>
<path d="M0 176h400v94H0z" fill="url(#air)"/><path d="M0 178q25-6 50 0t50 0 50 0 50 0 50 0 50 0 50 0 50 0" stroke="#bfe0de" stroke-width="2" fill="none"/>
<g fill="#cdd5d8">@foreach([58,118,178,238,298,338] as $x)<rect x="{{ $x }}" y="128" width="6" height="128"/>@endforeach</g>
<path d="M36 52 200 22 364 52v7H36z" fill="#97a5ab"/><path d="M36 52 200 22 364 52" stroke="#6c7a80" stroke-width="2" fill="none"/>
<rect x="60" y="59" width="4" height="70" fill="#b3a07c"/><rect x="336" y="59" width="4" height="70" fill="#b3a07c"/>
@foreach([64,96] as $y)
<rect x="70" y="{{ $y }}" width="260" height="26" fill="#f6f1e6"/><rect x="70" y="{{ $y }}" width="260" height="26" fill="url(#kw)"/>
@for($i=0;$i<11;$i++)<use href="#ck" x="{{ 74 + $i*23 }}" y="{{ $y + 6 }}" width="19" height="17"/>@endfor
<rect x="68" y="{{ $y + 26 }}" width="264" height="5" rx="2" fill="#c9a227"/>
@endforeach
<rect x="52" y="128" width="296" height="5" fill="#a08a63"/>
<g fill="#7a5a2e">@foreach([[88,142],[104,156],[140,148],[163,163],[196,141],[214,158],[251,150],[272,166],[300,144],[318,160],[122,168],[232,170]] as [$x,$y])<circle cx="{{ $x }}" cy="{{ $y }}" r="2.3"/>@endforeach</g>
<g stroke="#7a5a2e" stroke-width="1" stroke-dasharray="2 4" opacity=".5">@foreach([96,152,205,262,310] as $x)<path d="M{{ $x }} 136v34"/>@endforeach</g>
<use href="#ik" x="80" y="196" width="40" height="12"/><use href="#ik" x="150" y="214" width="46" height="14"/><use href="#ik" x="240" y="200" width="40" height="12"/><use href="#ik" x="290" y="232" width="46" height="14"/><use href="#ik" x="110" y="240" width="36" height="11"/>
<g font-family="system-ui,sans-serif" font-weight="800" font-size="12" text-anchor="middle">
@foreach([[355,78,1],[40,150,2],[200,198,3],[350,212,4]] as [$x,$y,$n])<circle cx="{{ $x }}" cy="{{ $y }}" r="11" style="fill:var(--y)" stroke="#fff" stroke-width="2"/><text x="{{ $x }}" y="{{ $y + 4 }}" style="fill:var(--yt)">{{ $n }}</text>@endforeach
</g></g>
</svg>
