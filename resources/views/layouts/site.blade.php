<!doctype html>
<html lang="{{ $loc }}">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }}</title>
<meta name="description" content="{{ $desc }}">
<link rel="canonical" href="{{ $canon }}">
<link rel="icon" href="/favicon.png" type="image/png">
<link rel="manifest" href="/manifest.webmanifest"><meta name="theme-color" content="#0b0a3d"><link rel="apple-touch-icon" href="/icons/icon-180.png">
@foreach($c['locales'] as $l => $pf)<link rel="alternate" hreflang="{{ $l }}" href="{{ $u($l, $path) }}">@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $u('hy', $path) }}">
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'HomeAndConstructionBusiness', 'name' => 'Cleanzy', 'url' => $u('hy'), 'logo' => url('/images/logo.png'), 'telephone' => $c['phone'], 'email' => $c['email'], 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Yerevan', 'addressCountry' => 'AM'], 'areaServed' => 'Yerevan', 'sameAs' => array_values(array_filter(config('home.social', []))), 'makesOffer' => collect($c['services'])->map(fn ($sv) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $sv['name'][$loc]]])->values()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Armenian:wght@400;500;700&family=Noto+Serif+Armenian:wght@600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#0b0a3d;--brand:#2a22c8;--tint:#e3e6ff;--bg:#f7f8ff;--line:#c9cdf0;--mute:#5b5d86}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;display:flex;flex-direction:column;background:var(--bg);color:var(--ink);font:16px/1.6 'Noto Sans Armenian',system-ui,sans-serif}
.page{flex:1}
h1,h2,h3,.logo b{font-family:'Noto Serif Armenian',Georgia,serif;line-height:1.25}a{color:var(--brand)}
.in{max-width:1100px;margin:0 auto;padding:0 5vw}
.top{background:rgba(255,255,255,.94);backdrop-filter:blur(8px);border-bottom:1px solid #e6e8f8;position:sticky;top:0;z-index:40;transition:box-shadow .3s}.top.sh{box-shadow:0 8px 24px rgba(11,10,61,.1)}
.bar{max-width:1100px;margin:0 auto;padding:8px 5vw;display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.logo{display:flex;align-items:center;gap:9px;color:var(--ink);text-decoration:none}.logo img{height:34px;width:auto}.logo b{font-size:22px}
nav{display:flex;gap:26px;flex-wrap:wrap;align-items:center}nav>a,.dd>a{color:var(--ink);text-decoration:none;font-size:14px;font-weight:500;padding:6px 0;border-bottom:2px solid transparent}
nav>a:hover,nav>a.on,.dd>a:hover{color:var(--brand);border-color:var(--brand)}
.dd{position:relative}.dd .panel{position:absolute;top:100%;left:-14px;min-width:300px;background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 20px 40px rgba(11,10,61,.16);padding:8px;display:none}
.dd:hover .panel,.dd:focus-within .panel{display:block;animation:pop .2s ease}.dd .panel a{display:block;padding:9px 12px;border-radius:10px;color:var(--ink);text-decoration:none;font-size:14px}.dd .panel a:hover{background:var(--tint);color:var(--brand)}
@keyframes pop{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:none}}
.right{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.acc{font-size:13px;color:var(--mute);text-decoration:none}
.lang{display:flex;border:1px solid var(--line);border-radius:99px;overflow:hidden}.lang a{padding:4px 11px;font-size:12px;text-decoration:none;color:var(--ink)}.lang .on{background:var(--brand);color:#fff}
.btn{display:inline-block;background:var(--brand);color:#fff;border-radius:99px;padding:12px 24px;font-weight:700;text-decoration:none;border:0;cursor:pointer;font-family:inherit;font-size:inherit;transition:transform .2s,box-shadow .2s,background .2s}.btn.sm{padding:7px 16px;font-size:13px}
.btn:hover{background:#1d17a3;transform:translateY(-2px);box-shadow:0 10px 22px rgba(42,34,200,.35)}
.btn.ghost{background:transparent;color:#fff;border:1px solid rgba(255,255,255,.45)}.btn.ghost:hover{background:rgba(255,255,255,.14);box-shadow:none}
.btn.light{background:#fff;color:var(--brand)}.btn.light:hover{background:var(--tint)}
.wrap{max-width:1000px;margin:0 auto;padding:36px 5vw}
.sec{padding:70px 0}.sec.alt{background:#eceeff}.sec h2{font-size:clamp(26px,4vw,38px);margin:0 0 30px}
.kick{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--brand);font-weight:700;margin-bottom:8px}
.hero3{background:radial-gradient(1200px 500px at 85% -10%,#2a22c8 0,transparent 60%),#0b0a3d;color:#fff;padding:70px 0 120px;overflow:hidden}
.hero3 .in{display:grid;grid-template-columns:1.05fr 1fr;gap:50px;align-items:center}.hero3 .kick{color:#9aa0ff}
.hero3 h1{font-size:clamp(34px,5.2vw,58px);margin:0 0 18px}.hero3 p.lead{color:#cfd2f7;font-size:18px;max-width:520px;margin:0 0 28px}
.btns{display:flex;gap:12px;flex-wrap:wrap}
.frame{position:relative;border-radius:30px;padding:12px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);box-shadow:0 30px 60px rgba(0,0,0,.35)}
.frame .im{border-radius:22px;overflow:hidden;aspect-ratio:4/3;background:#1d17a3}.frame img{width:100%;height:100%;object-fit:cover;display:block;animation:kb 18s ease-in-out infinite alternate}
@keyframes kb{from{transform:scale(1)}to{transform:scale(1.12) translate(-1.5%,-1%)}}
.badge{position:absolute;background:#fff;color:var(--ink);border-radius:16px;padding:10px 16px;box-shadow:0 14px 30px rgba(11,10,61,.3);animation:fl 5s ease-in-out infinite}.badge b{display:block;font:700 22px 'Noto Serif Armenian',serif;color:var(--brand)}.badge span{font-size:12px;color:var(--mute)}
.badge.a{left:-22px;bottom:34px}.badge.b{right:-14px;top:30px;animation-delay:-2.5s}
@keyframes fl{0%,100%{transform:translateY(0)}50%{transform:translateY(-9px)}}
.scroll{display:inline-block;margin-top:34px;color:#9aa0ff;text-decoration:none;font-size:13px}.scroll i{display:inline-block;animation:bn 1.6s infinite;font-style:normal;margin-left:6px}
@keyframes bn{50%{transform:translateY(5px)}}
.strip{margin-top:-64px;position:relative;z-index:2}.strip .box3{background:#fff;border:1px solid var(--line);border-radius:24px;box-shadow:0 20px 50px rgba(11,10,61,.12);display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));padding:8px}
.strip .box3>div{padding:20px 24px;text-align:center}.strip .box3>div+div{border-left:1px solid #eceeff}.strip b{display:block;font:700 34px 'Noto Serif Armenian',serif;color:var(--brand)}.strip span{font-size:14px;color:var(--mute)}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px}
.fx{overflow:hidden;position:relative}.fx img,.fx video{transition:transform .7s cubic-bezier(.2,.7,.2,1)}.fx:hover img,.fx:hover video{transform:scale(1.09)}
.svc{display:block;background:#fff;border:1px solid var(--line);border-radius:20px;text-decoration:none;color:var(--ink);transition:box-shadow .3s,transform .3s}
.svc:hover,.svc:focus-visible{box-shadow:0 22px 44px rgba(11,10,61,.16);transform:translateY(-6px)}
.svc .ph{aspect-ratio:4/3;background:var(--tint);position:relative;overflow:hidden}.svc .ph img{width:100%;height:100%;object-fit:cover;display:block}
.svc .ph:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 45%,rgba(11,10,61,.55))}.svc .num{position:absolute;left:14px;bottom:10px;z-index:1;color:#fff;font:700 15px 'Noto Serif Armenian',serif;letter-spacing:.1em}
.svc .tx{padding:18px 20px 20px}.svc h3{margin:0 0 6px;font-size:19px}.svc p{margin:0 0 12px;color:var(--mute);font-size:14px}.svc .pr{display:flex;justify-content:space-between;align-items:center;color:var(--brand);font-weight:700;font-size:14px}
.svc .go{display:inline-grid;place-items:center;width:34px;height:34px;border-radius:50%;background:var(--tint);transition:transform .3s,background .3s}.svc:hover .go{transform:translateX(6px);background:var(--brand);color:#fff}
.why{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px}.why div{background:#fff;border-radius:20px;padding:24px;border:1px solid #e1e4fa;transition:transform .3s,box-shadow .3s}.why div:hover{transform:translateY(-5px);box-shadow:0 16px 34px rgba(11,10,61,.1)}
.why svg{width:30px;height:30px;stroke:var(--brand);fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}.why h3{margin:12px 0 4px;font-size:18px}.why p{margin:0;color:var(--mute);font-size:14px}
.proc{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:22px}.proc .st{background:#fff;border:1px solid var(--line);border-radius:20px;padding:26px 22px}
.proc .st i{font:700 40px 'Noto Serif Armenian',serif;color:#c9cdf0;font-style:normal;display:block;line-height:1;margin-bottom:10px;transition:color .3s}.proc .st:hover i{color:var(--brand)}
.gal{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px}
.gl{margin:0;border-radius:20px;cursor:zoom-in;aspect-ratio:4/3;background:#0b0a3d}.gl img,.gl video{width:100%;height:100%;object-fit:cover;display:block}
.gl figcaption{position:absolute;inset:auto 0 0 0;padding:34px 16px 14px;color:#fff;font-size:14px;background:linear-gradient(transparent,rgba(11,10,61,.8));transform:translateY(40%);opacity:0;transition:.4s}.gl:hover figcaption,.gl:focus-visible figcaption{transform:none;opacity:1}
.gl figcaption i{font-style:normal;font-family:'Noto Serif Armenian',serif;color:#9aa0ff;margin-right:8px}.gl .play{position:absolute;inset:0;display:grid;place-items:center;font-size:34px;color:#fff;text-shadow:0 4px 16px rgba(0,0,0,.5);pointer-events:none}
.lb{position:fixed;inset:0;background:rgba(5,5,30,.92);display:none;place-items:center;z-index:100;padding:20px}.lb.on{display:grid;animation:pop .25s}.lb img,.lb video{max-width:92vw;max-height:86vh;border-radius:14px}
.lb button{position:absolute;top:14px;right:18px;background:none;border:0;color:#fff;font-size:38px;cursor:pointer}
.rev{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px}.rev div{background:#fff;border:1px solid var(--line);border-radius:20px;padding:22px}.rev .stars{color:#f0a800;letter-spacing:2px}.rev p{margin:8px 0 12px}.rev b{font-size:14px}
.band{background:linear-gradient(120deg,#2a22c8,#5b52f0,#2a22c8);background-size:200% 100%;animation:sl 12s linear infinite;color:#fff;border-radius:30px;padding:48px 24px;text-align:center}.band h2{margin:0 0 10px;color:#fff}.band p{margin:0 0 22px;color:#dfe1ff}
@keyframes sl{to{background-position:200% 0}}
.banner{position:relative;color:#fff;padding:80px 0 60px;background:#0b0a3d;overflow:hidden}.banner .bgi{position:absolute;inset:0;background-size:cover;background-position:center;opacity:.55;transform:scale(1.05);animation:kb 20s ease-in-out infinite alternate}
.banner:after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(11,10,61,.92),rgba(11,10,61,.35))}.banner .in{position:relative;z-index:1}.banner h1{margin:0 0 10px;font-size:clamp(30px,5vw,48px)}.banner p{color:#cfd2f7;font-size:18px;max-width:620px;margin:0}
.chk{list-style:none;padding:0}.chk li{padding:8px 0 8px 34px;position:relative}.chk li:before{content:"✓";position:absolute;left:0;top:8px;width:24px;height:24px;border-radius:50%;background:var(--tint);color:var(--brand);display:grid;place-items:center;font-size:13px;font-weight:700}
.team{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:18px}.team .m{background:#fff;border:1px solid var(--line);border-radius:20px;overflow:hidden;text-align:center}.team .ph{aspect-ratio:1;background:var(--tint);display:grid;place-items:center;font:700 54px 'Noto Serif Armenian',serif;color:var(--brand)}.team img{width:100%;height:100%;object-fit:cover}.team .t{padding:12px}.team small{color:var(--mute)}
.rv{opacity:0;transform:translateY(26px);transition:opacity .8s ease,transform .8s cubic-bezier(.2,.7,.2,1)}.rv.in-view{opacity:1;transform:none}.rv.d1{transition-delay:.1s}.rv.d2{transition-delay:.2s}.rv.d3{transition-delay:.3s}
.box{background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 20px;margin:16px 0}
ol.steps{padding-left:20px}ol.steps li{margin:8px 0}ul{padding-left:20px}details{padding:12px 0;border-bottom:1px solid var(--line)}summary{cursor:pointer;font-weight:500}
.wrap input[type=text],.wrap input[type=tel],.wrap input[type=email],.wrap input[type=password],.wrap textarea{width:100%;padding:9px 10px;border:1px solid var(--line);border-radius:10px;font:inherit;background:#fff;color:var(--ink)}
.wrap textarea{height:130px}.err{color:#b3261e;font-size:13px;margin-top:4px}.hp{position:absolute;left:-9999px}
.ic{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
.fab{position:fixed;right:16px;bottom:16px;display:flex;flex-direction:column;gap:10px;z-index:30}.fab a{width:48px;height:48px;border-radius:50%;display:grid;place-items:center;color:#fff;box-shadow:0 6px 16px rgba(11,10,61,.3);transition:transform .2s}.fab a:hover{transform:scale(1.1)}.fab .call{background:var(--brand)}.fab .wa{background:#1fa855}
footer{background:var(--ink);color:#c7c9ee;font-size:14px;margin-top:40px}
footer .grid3{max-width:1100px;margin:0 auto;padding:44px 5vw 28px;display:grid;grid-template-columns:1.4fr 1fr 1.2fr;gap:40px}
footer b.h{display:block;color:#fff;font-family:'Noto Serif Armenian',serif;font-size:18px;margin-bottom:10px}
footer a{color:#c7c9ee;text-decoration:none}footer a:hover{color:#fff}footer .l{display:flex;gap:10px;align-items:center;margin:8px 0}footer .m a{display:block;margin:8px 0}
footer .soc{display:flex;gap:12px;margin-top:16px}footer .soc a{width:42px;height:42px;border:1px solid #34336f;border-radius:50%;display:grid;place-items:center;transition:.25s}footer .soc a:hover{background:var(--brand);border-color:var(--brand);transform:translateY(-3px)}
footer .copy{border-top:1px solid #23225a;text-align:center;padding:16px 5vw;font-size:13px;color:#9b9dd0}
@media(max-width:800px){footer .grid3{grid-template-columns:1fr;gap:24px}nav{gap:16px}.hero3 .in{grid-template-columns:1fr}.dd .panel{display:none!important}.badge.a{left:6px}.badge.b{right:6px}.strip .box3>div+div{border-left:0}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.rv{opacity:1;transform:none}}
</style>
@stack('styles')
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></symbol>
<symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>
<symbol id="i-chat" viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4z"/></symbol>
<symbol id="i-fb" viewBox="0 0 24 24"><path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8.5a.5.5 0 0 1 .5-.5z"/></symbol>
<symbol id="i-ig" viewBox="0 0 24 24"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.3" cy="6.7" r=".7"/></symbol>
<symbol id="i-tt" viewBox="0 0 24 24"><path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.3 2.4 1.9 4 4.5 4.2"/></symbol>
</defs></svg>
@php
  $m = $c['ui']['menu'][$loc];
  $items = [[$m[0], $u($loc), ''], [$m[1], $u($loc, 'about'), 'about'], [$m[2], $u($loc) . '#services', 'services'], [$m[3], $u($loc, 'contact'), 'contact']];
  $social = config('home.social', []); $sicons = ['Facebook' => 'i-fb', 'Instagram' => 'i-ig', 'TikTok' => 'i-tt'];
  $wa = preg_replace('/\D/', '', $c['phone']);
@endphp
<header class="top" id="top"><div class="bar">
  <a class="logo" href="{{ $u($loc) }}" aria-label="Cleanzy"><img src="/images/logo.png" alt="" width="26" height="34"><b>Cleanzy</b></a>
  <nav aria-label="Menu">
    <a href="{{ $items[0][1] }}" class="{{ $path === '' ? 'on' : '' }}">{{ $items[0][0] }}</a>
    <a href="{{ $items[1][1] }}" class="{{ $path === 'about' ? 'on' : '' }}">{{ $items[1][0] }}</a>
    <div class="dd"><a href="{{ $items[2][1] }}">{{ $items[2][0] }} <span aria-hidden="true">▾</span></a>
      <div class="panel">@foreach($c['services'] as $sl => $sv)<a href="{{ $u($loc, "services/$sl") }}">{{ $sv['name'][$loc] }}</a>@endforeach</div></div>
    <a href="{{ $items[3][1] }}" class="{{ $path === 'contact' ? 'on' : '' }}">{{ $items[3][0] }}</a>
  </nav>
  <div class="right">
    <a class="acc" href="{{ $u($loc, 'account') }}">{{ config("order_ui.acc_my.$loc") }}</a>
    <div class="lang">@foreach(['hy' => 'ՀԱՅ', 'ru' => 'RU', 'en' => 'EN'] as $l => $lab)<a href="{{ $u($l, $path) }}" hreflang="{{ $l }}" class="{{ $l == $loc ? 'on' : '' }}">{{ $lab }}</a>@endforeach</div>
    <a class="btn sm" href="{{ $u($loc, 'order') }}">{{ $c['ui']['nav'][$loc][2] }}</a>
  </div>
</div></header>
<div class="page">@yield('content')</div>
<footer>
  <div class="grid3">
    <div><b class="h">Cleanzy</b><p style="margin:0;max-width:300px">{{ $c['ui']['desc'][$loc] }}</p>
      <div class="soc">@foreach($social as $name => $link)@if($link)<a href="{{ $link }}" target="_blank" rel="noopener" aria-label="{{ $name }}" title="{{ $name }}"><svg class="ic"><use href="#{{ $sicons[$name] ?? 'i-chat' }}"/></svg></a>@endif @endforeach</div></div>
    <div class="m"><b class="h">{{ $loc === 'hy' ? 'Մենյու' : ($loc === 'ru' ? 'Меню' : 'Menu') }}</b>@foreach($items as $it)<a href="{{ $it[1] }}">{{ $it[0] }}</a>@endforeach</div>
    <div><b class="h">{{ $m[3] }}</b>
      <div class="l"><svg class="ic"><use href="#i-pin"/></svg>{{ $c['ui']['addr'][$loc] }}</div>
      <div class="l"><svg class="ic"><use href="#i-mail"/></svg><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></div>
      <div class="l"><svg class="ic"><use href="#i-phone"/></svg><a href="tel:+{{ $wa }}">{{ $c['phone'] }}</a></div>
    </div>
  </div>
  <div class="copy">© {{ date('Y') }} Cleanzy · {{ $c['ui']['rights'][$loc] }}</div>
</footer>
<div class="fab"><a class="wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg class="ic" style="width:24px;height:24px"><use href="#i-chat"/></svg></a><a class="call" href="tel:+{{ $wa }}" aria-label="{{ $c['phone'] }}"><svg class="ic" style="width:24px;height:24px"><use href="#i-phone"/></svg></a></div>
<script>
(function () {
  var rm = matchMedia('(prefers-reduced-motion: reduce)').matches, $ = function (s) { return [].slice.call(document.querySelectorAll(s)); };
  var top = document.getElementById('top'); addEventListener('scroll', function () { top.classList.toggle('sh', scrollY > 8); }, { passive: true });
  function count(el) {
    var to = +el.dataset.count, suf = el.dataset.suf || '', t0 = null;
    if (rm) { el.textContent = to + suf; return; }
    (function step(t) { t0 = t0 || t; var p = Math.min((t - t0) / 1300, 1); el.textContent = Math.round(to * (1 - Math.pow(1 - p, 3))) + suf; if (p < 1) requestAnimationFrame(step); })(performance.now());
  }
  var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (!e.isIntersecting) return; e.target.classList.add('in-view'); if (e.target.dataset.count) count(e.target); io.unobserve(e.target); });
  }, { threshold: .15 }) : null;
  $('.rv,[data-count]').forEach(function (el) { io ? io.observe(el) : (el.classList.add('in-view'), el.dataset.count && count(el)); });
  var gl = $('.gl');
  if (gl.length) {
    var lb = document.createElement('div'); lb.className = 'lb'; lb.innerHTML = '<button aria-label="Close">&times;</button><div></div>'; document.body.appendChild(lb);
    var cur = 0, stage = lb.children[1];
    function show(i) { cur = (i + gl.length) % gl.length; var g = gl[cur]; stage.innerHTML = g.dataset.type === 'video' ? '<video src="' + g.dataset.src + '" controls autoplay playsinline></video>' : '<img src="' + g.dataset.src + '" alt="">'; lb.classList.add('on'); }
    function close() { lb.classList.remove('on'); stage.innerHTML = ''; }
    gl.forEach(function (g, i) { g.addEventListener('click', function () { show(i); }); g.addEventListener('keydown', function (e) { if (e.key === 'Enter') show(i); }); });
    lb.addEventListener('click', function (e) { if (e.target !== stage.firstChild) close(); });
    addEventListener('keydown', function (e) { if (!lb.classList.contains('on')) return; if (e.key === 'Escape') close(); if (e.key === 'ArrowRight') show(cur + 1); if (e.key === 'ArrowLeft') show(cur - 1); });
  }
  new Image().src = '/t?' + Date.now(); // tells the statistics that a real browser opened the page
  if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(function () {});
})();
</script>
</body></html>
