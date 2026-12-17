<footer><div class="w"><p><b>{{ $s['bumdes_nama'] }}</b> · {{ $s['unit_nama'] }}@if($s['teks_kaki'])<br>{{ $s['teks_kaki'] }}@endif</p>
@include('tur._sosial')
<p>@if($diperbarui)Informasi diperbarui {{ $diperbarui }}. @endif<a href="{{ url('/') }}">Tur</a>@if($s['tampil_data']) · <a href="{{ url('/data') }}">Data</a>@endif</p><p id="off">✓ Halaman tersimpan di HP Anda dan tetap bisa dibuka tanpa sinyal.</p></div></footer>
<script>
(function(){var d=document,h=d.documentElement,q=function(s){return d.querySelector(s)};
q('#aa').onclick=function(){var b=h.classList.toggle('besar');try{localStorage.besar=b?1:''}catch(e){}};
var n=d.querySelectorAll('.nav a');if(n.length&&'IntersectionObserver'in window){var o=new IntersectionObserver(function(es){es.forEach(function(e){if(!e.isIntersecting)return;n.forEach(function(a){var on=a.hash=='#'+e.target.id;a.classList.toggle('on',on);if(on){var w=a.parentNode;w.scrollTo({left:w.scrollLeft+a.getBoundingClientRect().left-w.getBoundingClientRect().left-40,behavior:'smooth'})}})})},{rootMargin:'-45% 0px -50% 0px'});d.querySelectorAll('section[id]').forEach(function(s){o.observe(s)})}
var dl=q('#bagikan'),sh=q('#bagi');if(sh&&dl){var u=dl.dataset.url,tk=dl.dataset.teks,tt=function(){dl.close?dl.close():dl.removeAttribute('open')};
sh.onclick=function(){dl.showModal?dl.showModal():dl.setAttribute('open','')};
dl.addEventListener('click',function(e){var r=dl.getBoundingClientRect();if(e.target.closest('[data-tutup]')||(e.target===dl&&(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)))tt()});
var sl=q('#salin');sl.onclick=function(){var b=sl,asli=b.textContent,ok=function(){b.textContent='✓ Tautan tersalin';setTimeout(function(){b.textContent=asli},2000)};
if(navigator.clipboard&&navigator.clipboard.writeText)navigator.clipboard.writeText(u).then(ok,function(){prompt('Salin tautan ini:',u)});else prompt('Salin tautan ini:',u)};
var la=q('#lain');if(navigator.share){la.hidden=false;la.onclick=function(){var o={title:d.title,text:tk,url:u};if(navigator.canShare&&!navigator.canShare(o))o={url:u};
navigator.share(o).catch(function(e){if(e&&e.name!=='AbortError')sl.onclick()})}}
q('#unduhqr').onclick=function(){var s=dl.querySelector('svg'),im=new Image();im.onload=function(){var c=d.createElement('canvas'),n=1024;c.width=c.height=n;var x=c.getContext('2d');x.fillStyle='#fff';x.fillRect(0,0,n,n);x.imageSmoothingEnabled=false;x.drawImage(im,0,0,n,n);
c.toBlob(function(b){var a=d.createElement('a');a.href=URL.createObjectURL(b);a.download='qr-tur-ayam-petelur.png';d.body.appendChild(a);a.click();a.remove();setTimeout(function(){URL.revokeObjectURL(a.href)},1000)})};
im.src='data:image/svg+xml;charset=utf-8,'+encodeURIComponent(new XMLSerializer().serializeToString(s))}}
if('serviceWorker'in navigator)addEventListener('load',function(){navigator.serviceWorker.register('sw.js').then(function(){if(navigator.serviceWorker.controller)q('#off').style.display='block'}).catch(function(){})});
})();
</script></body></html>
