{{-- Pratinjau, crop & pengecilan otomatis untuk <input type="file" data-gambar="logo|favicon|foto">.
     Gambar diperkecil di browser sebelum dikirim, sehingga server (GD) tidak perlu membuka gambar raksasa.
     Bila browser tidak mendukung, file asli dikirim apa adanya dan server tetap memeriksa ukurannya. --}}
<style>
.galat{background:#fdecea;color:#a52a26;border-radius:6px;padding:6px 10px;margin-top:6px;font-size:13px}
.ung{display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:10px;margin-top:8px}.ung:empty{display:none}
.ung .it{background:#f7f9fa;border:1px solid var(--l);border-radius:10px;padding:8px;font-size:12px;display:flex;flex-direction:column;gap:5px;min-width:0}
.ung .it img{width:100%;height:120px;object-fit:contain;border-radius:6px;background:repeating-conic-gradient(#e3eaed 0 25%,#fff 0 50%) 0 0/16px 16px}
.ung .it b{font-size:12px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}.ung .it .bantu{font-size:12px;margin:0}
.ung .it.sibuk{opacity:.7}.ung .it.gagal{border-color:#e2a29d;background:#fdf3f2}.ung .it .galat{margin:0}
.ung .putar{width:100%;height:120px;display:flex;align-items:center;justify-content:center;color:#5b6b73}
.crop{position:fixed;inset:0;z-index:50;background:#0c2e3ecc;display:flex;align-items:center;justify-content:center;padding:10px}.crop[hidden]{display:none}
.crop .kotak{background:#fff;border-radius:12px;padding:14px;max-width:100%;max-height:100%;overflow:auto}
.crop .area{position:relative;overflow:hidden;line-height:0;margin:0 auto;width:max-content;max-width:100%;touch-action:none;user-select:none;-webkit-user-select:none;background:repeating-conic-gradient(#e3eaed 0 25%,#fff 0 50%) 0 0/16px 16px}
.crop .area img{display:block;max-width:min(860px,calc(100vw - 48px));max-height:calc(100vh - 210px);pointer-events:none}
.crop .sel{position:absolute;border:2px solid #fff;outline:1px dashed #0c2e3e;box-shadow:0 0 0 9999px #0c2e3e99;cursor:move}
.crop .sel i{position:absolute;width:22px;height:22px;background:#fff;border:3px solid var(--p);border-radius:50%}
.crop .sel i[data-h=nw]{left:-2px;top:-2px;cursor:nwse-resize}.crop .sel i[data-h=ne]{right:-2px;top:-2px;cursor:nesw-resize}
.crop .sel i[data-h=sw]{left:-2px;bottom:-2px;cursor:nesw-resize}.crop .sel i[data-h=se]{right:-2px;bottom:-2px;cursor:nwse-resize}
.crop .alat{display:flex;flex-wrap:wrap;gap:8px 14px;align-items:center;margin:10px 0}.crop .alat label{margin:0;display:flex;gap:6px;align-items:center}.crop .alat select{width:auto;padding:5px 8px}
</style>
<script>
(function(){
var d=document,JENIS=['image/jpeg','image/png','image/webp'],MAKS_ASLI=60<<20,KERJA=2400,MIN=24;
// logo: tinggi maks 480 px (server memakai 120 px); favicon: persegi 256 px; foto: sisi terpanjang 1600 px (server memakai 800 px)
var PROFIL={logo:{rasio:0,tinggi:480,tipe:'image/png'},favicon:{rasio:1,kunci:1,sisi:256,tipe:'image/png'},foto:{rasio:0,sisi:1600,tipe:'image/jpeg',q:.86}};
var bisaGanti=(function(){try{return !!new DataTransfer().items}catch(e){return false}})();
function el(t,c,teks){var e=d.createElement(t);if(c)e.className=c;if(teks!=null)e.textContent=teks;return e}
function uk(n){return n>=1048576?(n/1048576).toFixed(1).replace('.',',')+' MB':Math.max(1,Math.round(n/1024))+' KB'}
function jepit(v,a,b){return Math.max(a,Math.min(b,v))}
function tombol(teks,kelas,fn){var b=el('button','btn s'+(kelas?' '+kelas:''),teks);b.type='button';b.onclick=fn;return b}
function pusat(W,H,r){if(!r)return{x:0,y:0,w:W,h:H};var w=W,h=W/r;if(h>H){h=H;w=H*r}return{x:(W-w)/2,y:(H-h)/2,w:w,h:h}}

// buka file jadi kanvas kerja (maks 2400 px) agar ringan saat crop; orientasi EXIF diterapkan browser
function baca(f){return new Promise(function(ok,no){
  if(JENIS.indexOf(f.type)<0)return no('Format tidak didukung ('+(f.type||'tidak dikenal')+'). Gunakan JPG, PNG, atau WebP.');
  if(f.size>MAKS_ASLI)return no('File terlalu besar ('+uk(f.size)+'). Maksimal '+uk(MAKS_ASLI)+'.');
  var u=URL.createObjectURL(f),img=new Image();img.src=u;
  (img.decode?img.decode():new Promise(function(a,b){img.onload=a;img.onerror=b})).then(function(){
    var w0=img.naturalWidth,h0=img.naturalHeight;if(!w0||!h0)throw 0;
    var s=Math.min(1,KERJA/Math.max(w0,h0)),c=el('canvas');c.width=Math.max(1,Math.round(w0*s));c.height=Math.max(1,Math.round(h0*s));
    var x=c.getContext('2d');x.imageSmoothingQuality='high';x.drawImage(img,0,0,c.width,c.height);
    URL.revokeObjectURL(u);ok({kanvas:c,w0:w0,h0:h0});
  }).catch(function(){URL.revokeObjectURL(u);no('Gambar tidak bisa dibaca. File mungkin rusak, bukan gambar, atau terlalu besar untuk dibuka di perangkat ini.')});
})}

// potong & perkecil dari kanvas kerja sesuai profil
function olah(it,p){return new Promise(function(ok,no){
  var k=it.kanvas,c=it.crop||{x:0,y:0,w:k.width,h:k.height},f=it.w0/k.width,cw=c.w*f,ch=c.h*f;
  var s=p.tinggi?Math.min(1,p.tinggi/ch):Math.min(1,p.sisi/Math.max(cw,ch));
  s=Math.min(s,c.w/cw); // jangan lebih besar dari resolusi kanvas kerja
  var W=Math.max(1,Math.round(cw*s)),H=Math.max(1,Math.round(ch*s)),o=el('canvas');o.width=W;o.height=H;
  var x=o.getContext('2d');x.imageSmoothingQuality='high';
  if(p.tipe==='image/jpeg'){x.fillStyle='#fff';x.fillRect(0,0,W,H)}
  try{x.drawImage(k,c.x,c.y,c.w,c.h,0,0,W,H)}catch(e){return no('Browser gagal memproses gambar. Coba gambar lain.')}
  o.toBlob(function(b){b?ok({blob:b,w:W,h:H}):no('Browser gagal memproses gambar. Coba gambar lain.')},p.tipe,p.q);
})}

// ---------- jendela crop (satu untuk semua kolom) ----------
var M,C;
function modal(){
  if(M)return M;
  M=el('div','crop');M.hidden=true;
  M.innerHTML='<div class="kotak" role="dialog" aria-modal="true" aria-labelledby="crop-j"><h2 id="crop-j" style="margin-top:0">Crop gambar</h2>'
    +'<p class="bantu" style="margin-top:-4px">Geser kotak untuk memindahkan, tarik bulatan di sudut untuk mengubah ukuran.</p>'
    +'<div class="area"><img alt=""><div class="sel"><i data-h="nw"></i><i data-h="ne"></i><i data-h="sw"></i><i data-h="se"></i></div></div>'
    +'<div class="alat"><label>Rasio <select><option value="0">Bebas</option><option value="1">1:1 persegi</option><option value="1.3333">4:3</option><option value="0.75">3:4</option><option value="1.7778">16:9</option></select></label><span class="bantu ket"></span></div>'
    +'<div class="aksi"><button type="button" class="btn" data-a="ok">Terapkan</button><button type="button" class="btn k" data-a="reset">Reset</button><button type="button" class="btn s" data-a="batal" style="background:#5b6b73">Batal</button></div></div>';
  d.body.appendChild(M);
  var img=M.querySelector('img'),sel=M.querySelector('.sel'),rs=M.querySelector('select'),area=M.querySelector('.area');
  M.gambar=function(){var b=C.box;sel.style.left=b.x+'px';sel.style.top=b.y+'px';sel.style.width=b.w+'px';sel.style.height=b.h+'px';
    var f=C.it.w0/C.it.kanvas.width*C.S;M.querySelector('.ket').textContent='Hasil potongan: '+Math.min(C.it.w0,Math.round(b.w*f))+' × '+Math.min(C.it.h0,Math.round(b.h*f))+' px (asli)'};
  M.ukur=function(){var W=img.clientWidth,H=img.clientHeight;return{W:W,H:H}};
  rs.onchange=function(){C.r=+rs.value;var u=M.ukur();C.box=pusat(u.W,u.H,C.r);M.gambar()};
  M.onclick=function(e){var a=e.target.dataset&&e.target.dataset.a;if(!a)return;
    if(a==='batal')tutup();
    if(a==='reset'){var u=M.ukur();C.box=pusat(u.W,u.H,C.r);M.gambar()}
    if(a==='ok'){var b=C.box,S=C.S,K=C.it.kanvas,x=jepit(b.x*S,0,K.width-1),y=jepit(b.y*S,0,K.height-1);
      C.it.crop={x:x,y:y,w:jepit(b.w*S,1,K.width-x),h:jepit(b.h*S,1,K.height-y)};C.it.rasio=C.r;var fn=C.selesai;tutup();fn()}};
  d.addEventListener('keydown',function(e){if(!M.hidden&&e.key==='Escape')tutup()});
  addEventListener('resize',function(){if(M.hidden||!C.S)return;var b=C.box,S=C.S;C.S=C.it.kanvas.width/img.clientWidth;var t=S/C.S;C.box={x:b.x*t,y:b.y*t,w:b.w*t,h:b.h*t};M.gambar()});
  sel.addEventListener('pointerdown',function(e){
    e.preventDefault();var h=e.target.dataset.h||'',a=area.getBoundingClientRect(),b0={x:C.box.x,y:C.box.y,w:C.box.w,h:C.box.h},x0=e.clientX,y0=e.clientY;
    try{sel.setPointerCapture(e.pointerId)}catch(_){}
    function gerak(ev){var u=M.ukur(),W=u.W,H=u.H,b=C.box,r=C.r;
      if(!h){b.x=jepit(b0.x+ev.clientX-x0,0,W-b0.w);b.y=jepit(b0.y+ev.clientY-y0,0,H-b0.h)}
      else{var kiri=h.indexOf('w')>=0,atas=h.indexOf('n')>=0,ax=kiri?b0.x+b0.w:b0.x,ay=atas?b0.y+b0.h:b0.y;
        var px=jepit(ev.clientX-a.left,0,W),py=jepit(ev.clientY-a.top,0,H),mw=kiri?ax:W-ax,mh=atas?ay:H-ay;
        var nw=Math.max(MIN,Math.abs(px-ax)),nh=Math.max(MIN,Math.abs(py-ay));
        if(r){nw=Math.min(Math.max(nw,nh*r),mw,mh*r);nh=nw/r}else{nw=Math.min(nw,mw);nh=Math.min(nh,mh)}
        b.w=nw;b.h=nh;b.x=kiri?ax-nw:ax;b.y=atas?ay-nh:ay}
      M.gambar()}
    function lepas(){sel.removeEventListener('pointermove',gerak);sel.removeEventListener('pointerup',lepas);sel.removeEventListener('pointercancel',lepas)}
    sel.addEventListener('pointermove',gerak);sel.addEventListener('pointerup',lepas);sel.addEventListener('pointercancel',lepas);
  });
  return M;
}
function tutup(){M.hidden=true;d.body.style.overflow='';if(C&&C.balik)C.balik.focus();C=null}
function bukaCrop(it,p,selesai,balik){
  var m=modal(),img=m.querySelector('img'),rs=m.querySelector('select');
  C={it:it,p:p,r:it.rasio!=null?it.rasio:(+p.rasio||0),selesai:selesai,balik:balik,S:0};
  rs.value=String(C.r);if(rs.value!==String(C.r))rs.value='0';rs.disabled=!!p.kunci;
  function siap(){C.S=it.kanvas.width/img.clientWidth;var c=it.crop;
    C.box=c?{x:c.x/C.S,y:c.y/C.S,w:c.w/C.S,h:c.h/C.S}:pusat(img.clientWidth,img.clientHeight,C.r);m.gambar();m.querySelector('[data-a=ok]').focus()}
  m.hidden=false;d.body.style.overflow='hidden';
  if(it.urlKerja&&img.getAttribute('src')===it.urlKerja&&img.complete)return siap();
  img.onload=siap;
  if(it.urlKerja)img.src=it.urlKerja;
  else it.kanvas.toBlob(function(b){it.urlKerja=URL.createObjectURL(b);img.src=it.urlKerja},'image/png');
}

// ---------- tiap kolom unggah ----------
function pasang(inp){
  var p=PROFIL[inp.dataset.gambar]||PROFIL.foto,maksKb=+inp.dataset.maksKb||0,maksTotal=+inp.dataset.maksTotalKb||0,maksJml=+inp.dataset.maksJumlah||0;
  var catatan=el('div'),pesan=el('div'),daftar=el('div','ung'),items=[],sinkron_=false;
  inp.parentNode.insertBefore(daftar,inp.nextSibling);inp.parentNode.insertBefore(pesan,daftar);inp.parentNode.insertBefore(catatan,pesan);
  inp.sibuk=function(){return items.some(function(i){return i.sibuk})};
  inp.tandai=function(teks){pesan.innerHTML='';if(teks)pesan.appendChild(el('div','galat',teks))};
  function namaBaru(n){return n.replace(/\.[^.]+$/,'')+(p.tipe==='image/png'?'.png':'.jpg')}
  function sinkron(){
    var total=0,ok=items.filter(function(i){return i.out});
    ok.forEach(function(i){total+=i.out.blob.size});
    inp.tandai(maksTotal&&total>maksTotal*1024?'Total ukuran foto '+uk(total)+' melebihi batas server '+uk(maksTotal*1024)+'. Hapus beberapa foto dari pilihan.':'');
    if(!bisaGanti)return;
    var dt=new DataTransfer();ok.forEach(function(i){dt.items.add(new File([i.out.blob],namaBaru(i.file.name),{type:p.tipe}))});
    sinkron_=true;inp.files=dt.files;sinkron_=false;
  }
  function hapus(it){items.splice(items.indexOf(it),1);it.kartu.remove();if(it.urlHasil)URL.revokeObjectURL(it.urlHasil);if(it.urlKerja)URL.revokeObjectURL(it.urlKerja);sinkron()}
  function kartu(it){
    var k=it.kartu;k.innerHTML='';k.className='it'+(it.sibuk?' sibuk':'')+(it.galat?' gagal':'');
    if(it.sibuk){k.appendChild(el('div','putar','Memproses…'))}
    else if(it.out){var im=el('img');im.alt='Pratinjau '+it.file.name;if(it.urlHasil)URL.revokeObjectURL(it.urlHasil);it.urlHasil=URL.createObjectURL(it.out.blob);im.src=it.urlHasil;k.appendChild(im)}
    k.appendChild(el('b',null,it.file.name)).title=it.file.name;
    if(it.galat)k.appendChild(el('div','galat',it.galat));
    if(it.out)k.appendChild(el('div','bantu',it.out.w+' × '+it.out.h+' px · '+uk(it.out.blob.size)+(it.crop?' · dipotong':'')+' (asli '+it.w0+' × '+it.h0+' px, '+uk(it.file.size)+')'));
    if(!it.sibuk){var a=el('div','aksi');
      if(it.kanvas&&bisaGanti)a.appendChild(tombol('Crop',null,function(){bukaCrop(it,p,function(){proses(it)},this)}));
      a.appendChild(tombol(it.galat?'Buang':'Hapus','m',function(){hapus(it)}));k.appendChild(a)}
  }
  function proses(it){
    it.sibuk=true;it.galat='';kartu(it);
    return olah(it,p).then(function(h){
      if(maksKb&&h.blob.size>maksKb*1024)throw 'Hasil gambar '+uk(h.blob.size)+', melebihi batas '+uk(maksKb*1024)+'. Crop bagian yang lebih kecil.';
      it.out=h;
    }).catch(function(m){it.out=null;it.galat=typeof m==='string'?m:'Gagal memproses gambar.'}).then(function(){it.sibuk=false;kartu(it);sinkron()});
  }
  inp.addEventListener('change',function(){
    if(sinkron_)return;
    items.forEach(function(i){if(i.urlHasil)URL.revokeObjectURL(i.urlHasil);if(i.urlKerja)URL.revokeObjectURL(i.urlKerja)});
    items=[];daftar.innerHTML='';inp.tandai('');catatan.innerHTML='';
    var fs=[].slice.call(inp.files||[]);if(!fs.length)return;
    if(maksJml&&fs.length>maksJml){
      catatan.appendChild(el('div','galat',bisaGanti?'Anda memilih '+fs.length+' foto. Maksimal '+maksJml+' foto sekali unggah, jadi hanya '+maksJml+' foto pertama yang dipakai.':'Maksimal '+maksJml+' foto sekali unggah. Pilih ulang paling banyak '+maksJml+' foto.'));
      fs=fs.slice(0,maksJml)}
    if(!bisaGanti)catatan.appendChild(el('div','bantu','Browser ini tidak mendukung crop dan pengecilan otomatis; gambar dikirim apa adanya.'));
    fs.forEach(function(f){
      var it={file:f,sibuk:true,kartu:el('div','it')};items.push(it);daftar.appendChild(it.kartu);kartu(it);
      baca(f).then(function(r){it.kanvas=r.kanvas;it.w0=r.w0;it.h0=r.h0;it.crop=p.rasio?(function(c){return c.w<r.kanvas.width-1||c.h<r.kanvas.height-1?c:null})(pusat(r.kanvas.width,r.kanvas.height,p.rasio)):null;
        if(!bisaGanti){it.out=null;it.sibuk=false;kartu(it);return}
        return proses(it)})
      .catch(function(m){it.sibuk=false;it.out=null;it.galat=typeof m==='string'?m:'Gagal memproses gambar.';kartu(it);sinkron()});
    });
    sinkron();
  });
}
d.querySelectorAll('input[type=file][data-gambar]').forEach(pasang);

// cegah kirim saat gambar masih diproses; tandai tombol saat mengunggah
d.addEventListener('submit',function(e){
  var f=e.target,ins=[].slice.call(f.querySelectorAll('input[type=file][data-gambar]'));if(!ins.length)return;
  var sibuk=ins.filter(function(i){return i.sibuk&&i.sibuk()});
  if(sibuk.length){e.preventDefault();sibuk.forEach(function(i){i.tandai('Tunggu sebentar, gambar masih diproses…')});return}
  if(ins.some(function(i){return i.files&&i.files.length}))f.querySelectorAll('button:not([type=button])').forEach(function(b){b.disabled=true;b.dataset.teks=b.textContent;b.textContent='Mengunggah…'});
});
addEventListener('pageshow',function(){d.querySelectorAll('button[data-teks]').forEach(function(b){b.disabled=false;b.textContent=b.dataset.teks;delete b.dataset.teks})});
})();
</script>
