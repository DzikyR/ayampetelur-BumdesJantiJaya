<style>
{!! \App\Support\Tema::css($s) !!}
*{box-sizing:border-box}html{font-size:106.25%;scroll-behavior:smooth;scroll-padding-top:56px}html.besar{font-size:122%}
body{margin:0;font:1rem/1.6 system-ui,-apple-system,"Segoe UI",Roboto,Ubuntu,sans-serif;color:var(--t);background:var(--bg);-webkit-text-size-adjust:100%}
a{color:var(--p)}h1,h2,h3{line-height:1.25;margin:0 0 .5em}h2{font-size:1.45rem;color:var(--pd)}h3{font-size:1.08rem}
p{margin:0 0 .8em}img{max-width:100%;height:auto;display:block}
.w{max-width:720px;margin:0 auto;padding:0 16px}
.top{background:var(--pk);color:#fff;padding:10px 0}.top .w{display:flex;align-items:center;gap:10px}
.lg{display:flex;align-items:center;gap:8px;flex:1;min-width:0;font-weight:700;font-size:.8rem;line-height:1.2}
.lg img{height:40px;width:auto;max-width:46%;object-fit:contain;background:#fff;border-radius:8px;padding:4px 8px}.bd{display:inline-flex;align-items:center;justify-content:center;height:32px;padding:0 8px;border-radius:8px;background:#fff;color:var(--pd);font-weight:800;font-size:.78rem}
.bd b{color:var(--y);margin-right:2px}
.tg{border:1px solid #ffffff55;background:none;color:#fff;border-radius:8px;padding:6px 9px;font:inherit;font-size:.78rem;cursor:pointer}.tg[aria-pressed=true]{background:var(--y);color:var(--yt);border-color:var(--y)}
.nav{position:sticky;top:0;z-index:9;background:#fff;border-bottom:1px solid var(--l);box-shadow:0 2px 8px #0c2e3e14}
.nav .w{display:flex;gap:6px;overflow-x:auto;padding:8px 12px;scrollbar-width:none}.nav .w::-webkit-scrollbar{display:none}
.nav a{flex:0 0 auto;text-decoration:none;color:var(--pd);background:var(--bg);border-radius:99px;padding:5px 12px;font-size:.82rem;font-weight:600;white-space:nowrap}
.nav a i{font-style:normal;display:inline-block;width:1.4em;height:1.4em;line-height:1.4em;text-align:center;border-radius:50%;background:var(--p);color:#fff;font-size:.72rem;margin-right:5px}
.nav a.on{background:var(--p);color:#fff}.nav a.on i{background:var(--y);color:var(--yt)}
.hero{background:linear-gradient(170deg,var(--pd),var(--p));color:#fff;padding:22px 0 30px}
.hero h1{font-size:1.7rem;margin:.3em 0 .4em}.hero p{color:#dceaf0}
.chips{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 16px;padding:0;list-style:none}.chips li{background:#ffffff1f;border-radius:99px;padding:3px 10px;font-size:.78rem}
.kicker{color:var(--y);font-weight:700;font-size:.8rem;letter-spacing:.06em;text-transform:uppercase}
.card{background:#fff;border-radius:16px;padding:16px;color:var(--t);box-shadow:0 4px 18px #0c2e3e1a}
.dg{width:100%;height:auto;display:block;border-radius:10px}
.leg{list-style:none;margin:12px 0 0;padding:0;display:grid;gap:8px}.leg li{display:flex;gap:10px;align-items:flex-start;font-size:.95rem}
.no{flex:0 0 auto;width:26px;height:26px;border-radius:50%;background:var(--y);color:var(--yt);font-weight:800;display:inline-flex;align-items:center;justify-content:center;font-size:.85rem}
.hasil{margin-top:12px;padding:10px 12px;border-radius:10px;background:var(--yl);font-weight:600}
.btn{display:inline-block;background:var(--y);color:var(--yt);font-weight:800;text-decoration:none;padding:12px 18px;border-radius:12px;margin-top:16px}
.etika{margin-top:16px;background:#ffffff14;border:1px solid #ffffff33;border-radius:14px;padding:12px 14px;font-size:.92rem}.etika ul{margin:.3em 0 0;padding-left:1.2em}
section.b{padding:30px 0 10px}section.b+section.b{border-top:1px solid var(--l)}
.ke{color:var(--p);font-weight:700;font-size:.78rem;text-transform:uppercase;letter-spacing:.06em}
.stat{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin:14px 0}
.stat div{background:#fff;border-radius:14px;padding:12px;border-left:5px solid var(--y)}.stat b{display:block;font-size:1.5rem;color:var(--pd);line-height:1.15}.stat span{font-size:.85rem;color:var(--m)}
.stat .lebar{grid-column:1/-1}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:12px;overflow:hidden;font-size:.92rem;margin:10px 0}th,td{padding:9px 10px;text-align:left;border-bottom:1px solid var(--l);vertical-align:top}th{background:var(--pd);color:#fff;font-weight:600;font-size:.82rem}
.bar{height:7px;background:var(--l);border-radius:9px;margin-top:4px}.bar i{display:block;height:100%;background:var(--p);border-radius:9px}
.tl{list-style:none;margin:16px 0;padding:0 0 0 22px;border-left:3px solid var(--y)}.tl li{position:relative;margin:0 0 16px;background:#fff;border-radius:12px;padding:12px 14px}
.tl li:before{content:"";position:absolute;left:-32px;top:16px;width:15px;height:15px;border-radius:50%;background:var(--p);border:3px solid var(--bg)}
.lab{display:inline-block;background:var(--yl);color:var(--ylt);font-size:.75rem;font-weight:700;border-radius:6px;padding:1px 8px;margin-bottom:4px}
.grid{display:grid;gap:10px;margin:14px 0}@media(min-width:560px){.grid{grid-template-columns:1fr 1fr}}
.grid>div{background:#fff;border-radius:14px;padding:14px}.grid h3{color:var(--pd);margin-bottom:.2em}
.alur{counter-reset:a;list-style:none;padding:0;margin:14px 0}.alur li{counter-increment:a;position:relative;background:#fff;border-radius:12px;padding:12px 14px 12px 52px;margin-bottom:10px}
.alur li:before{content:counter(a);position:absolute;left:12px;top:12px;width:28px;height:28px;border-radius:50%;background:var(--p);color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
.alur li:not(:last-child):after{content:"";position:absolute;left:25px;bottom:-11px;width:2px;height:12px;background:var(--p)}
.awas{background:#fff1f0;border:2px solid #d9534f;border-radius:14px;padding:12px 14px;margin:14px 0}.awas b{color:#a52a26}
.info{background:#e7f2f6;border-radius:12px;padding:12px 14px;margin:12px 0;font-size:.95rem}
.gal{display:flex;gap:10px;overflow-x:auto;scroll-snap-type:x mandatory;margin:14px -16px;padding:0 16px}.gal figure{flex:0 0 88%;scroll-snap-align:center}
figure{margin:14px 0}figure img{border-radius:12px;background:#d5dee2;width:100%}figcaption{font-size:.82rem;color:var(--m);margin-top:5px}
.gal figure{margin:0}
details{background:#fff;border-radius:12px;margin:8px 0;padding:0 14px}summary{cursor:pointer;font-weight:600;padding:12px 18px 12px 0;list-style:none;position:relative}summary::-webkit-details-marker{display:none}
summary:after{content:"+";position:absolute;right:0;top:9px;font-size:1.3rem;color:var(--p)}details[open] summary:after{content:"–"}details>div{padding:0 0 12px;color:#33444b}
.kat{margin:18px 0 4px;font-size:.85rem;color:var(--m);text-transform:uppercase;letter-spacing:.06em}
dl{background:#fff;border-radius:12px;padding:6px 14px;margin:10px 0}dt{font-weight:700;color:var(--pd);margin-top:8px}dd{margin:0 0 8px;border-bottom:1px solid var(--l);padding-bottom:8px}dd:last-child{border:0}
.lanjut{display:block;margin:18px 0 6px;padding:12px 14px;border-radius:12px;background:var(--pd);color:#fff;text-decoration:none;font-weight:600}.lanjut small{display:block;color:var(--y);font-weight:700;font-size:.75rem;text-transform:uppercase}
.sos{display:flex;flex-wrap:wrap;gap:8px;margin:10px 0}.sos a{background:#fff;border-radius:99px;padding:6px 14px;text-decoration:none;font-weight:600;font-size:.9rem}footer .sos a{background:#ffffff1a;color:#fff}
.kontak .k{display:block;width:100%;text-align:left;background:#fff;border:0;border-radius:12px;padding:12px 14px;margin:8px 0;text-decoration:none;font:inherit;font-weight:600;color:var(--p);cursor:pointer}
dialog.bagi{border:0;border-radius:16px;padding:16px;width:min(380px,calc(100vw - 24px));max-height:calc(100vh - 24px);overflow:auto;background:var(--bg);color:var(--t);box-shadow:0 10px 40px #0c2e3e66}dialog.bagi::backdrop{background:#0c2e3ecc}
.bagi-kepala{display:flex;align-items:center;justify-content:space-between;gap:10px}.bagi-kepala h3{margin:0;color:var(--pd);font-size:1.15rem}
.tutup{flex:0 0 auto;border:0;background:#fff;width:38px;height:38px;border-radius:50%;font-size:1.5rem;line-height:1;cursor:pointer;color:var(--pd)}
.bagi .kolab{margin:12px 0 4px}.bagi-info{text-align:center;font-size:.9rem;color:var(--m);margin:0 0 6px}
.qr-bingkai{margin:8px auto;max-width:230px;background:#fff;border-radius:14px;padding:12px 12px 8px;text-align:center}.qr-bingkai svg{display:block;width:100%;height:auto}.qr-bingkai figcaption{margin-top:2px}
.tautan{text-align:center;font-size:.85rem;font-weight:600;color:var(--pd);word-break:break-all;margin:0 0 8px}
.kontak .k.wa{background:#0f7a43;color:#fff}[hidden]{display:none!important}
.kolab{display:flex;gap:12px;align-items:center;justify-content:center;margin:14px 0}.kolab span{font-size:1.4rem;color:var(--m)}
footer{background:var(--pk);color:#b9cfd8;font-size:.82rem;padding:20px 0 28px;margin-top:30px}footer a{color:#fff}
#off{display:none;margin-top:6px;color:var(--y)}
@media print{.nav,.top .tg,#off,.lanjut,.btn,#bagi,dialog.bagi{display:none}body{background:#fff}}
</style>
