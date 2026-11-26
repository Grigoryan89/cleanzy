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
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'HomeAndConstructionBusiness', 'name' => 'Cleanzy', 'url' => $u('hy'), 'logo' => url('/images/logo.png'), 'telephone' => $c['phone'], 'email' => $c['email'], 'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Yerevan', 'addressCountry' => 'AM'], 'areaServed' => 'Yerevan', 'makesOffer' => collect($c['services'])->map(fn ($sv) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $sv['name'][$loc]]])->values()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Armenian:wght@400;500;700&family=Noto+Serif+Armenian:wght@600;700&display=swap" rel="stylesheet">
<style>
:root{--ink:#0b0a3d;--brand:#2a22c8;--tint:#e3e6ff;--bg:#f7f8ff;--line:#c9cdf0;--mute:#5b5d86}
*{box-sizing:border-box}html{scroll-behavior:smooth}
body{margin:0;min-height:100vh;display:flex;flex-direction:column;background:var(--bg);color:var(--ink);font:16px/1.6 'Noto Sans Armenian',system-ui,sans-serif}
.page{flex:1}
h1,h2,h3,.logo b{font-family:'Noto Serif Armenian',Georgia,serif;line-height:1.25}a{color:var(--brand)}
.in{max-width:1100px;margin:0 auto;padding:0 5vw}
.top{background:#fff;border-bottom:1px solid #e6e8f8;position:sticky;top:0;z-index:20}
.bar{max-width:1100px;margin:0 auto;padding:8px 5vw;display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.logo{display:flex;align-items:center;gap:9px;color:var(--ink);text-decoration:none}.logo img{height:34px;width:auto}.logo b{font-size:22px}
nav{display:flex;gap:26px;flex-wrap:wrap}nav a{color:var(--ink);text-decoration:none;font-size:14px;font-weight:500;padding:4px 0;border-bottom:2px solid transparent}
nav a:hover,nav a.on{color:var(--brand);border-color:var(--brand)}
.right{display:flex;align-items:center;gap:12px;flex-wrap:wrap}.acc{font-size:13px;color:var(--mute);text-decoration:none}
.lang{display:flex;border:1px solid var(--line);border-radius:99px;overflow:hidden}.lang a{padding:4px 11px;font-size:12px;text-decoration:none;color:var(--ink)}.lang .on{background:var(--brand);color:#fff}
.btn{display:inline-block;background:var(--brand);color:#fff;border-radius:99px;padding:11px 22px;font-weight:700;text-decoration:none;border:0;cursor:pointer;font-family:inherit;font-size:inherit}.btn.sm{padding:7px 16px;font-size:13px}
.btn:hover{background:#1d17a3}
.wrap{max-width:1000px;margin:0 auto;padding:36px 5vw}
.hero{background:var(--ink);color:#fff;padding:60px 5vw}.hero .in{padding:0}.hero h1{font-size:clamp(30px,5vw,48px);margin:0 0 14px}.hero p{max-width:560px;color:#d4d6f5;margin:0 0 26px}
.sec{padding:54px 0}.sec.alt{background:#eceeff}.sec h2{font-size:clamp(26px,4vw,36px);margin:0 0 26px}
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px}
.svc{display:block;background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden;text-decoration:none;color:var(--ink);transition:box-shadow .2s,transform .2s}
.svc:hover,.svc:focus-visible{box-shadow:0 12px 28px rgba(11,10,61,.14);transform:translateY(-3px)}
.svc .ph{aspect-ratio:3/2;background:var(--tint)}.svc .ph img{width:100%;height:100%;object-fit:cover;display:block}
.svc .tx{padding:16px 18px 18px}.svc h3{margin:0 0 8px;font-size:18px}.svc .pr{display:flex;justify-content:space-between;color:var(--mute);font-size:14px}.svc .pr span:first-child b{color:var(--brand)}
.why{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px}.why div{background:#fff;border-radius:18px;padding:22px;border:1px solid #e1e4fa}
.why svg{width:30px;height:30px;stroke:var(--brand);fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}.why h3{margin:12px 0 4px;font-size:18px}.why p{margin:0;color:var(--mute);font-size:14px}
.box{background:#fff;border:1px solid var(--line);border-radius:14px;padding:16px 20px;margin:16px 0}
ol.steps{padding-left:20px}ol.steps li{margin:8px 0}ul{padding-left:20px}details{padding:10px 0;border-bottom:1px solid var(--line)}summary{cursor:pointer;font-weight:500}
.wrap input[type=text],.wrap input[type=tel],.wrap input[type=email],.wrap input[type=password],.wrap textarea{width:100%;padding:9px 10px;border:1px solid var(--line);border-radius:10px;font:inherit;background:#fff;color:var(--ink)}
.wrap textarea{height:130px}.err{color:#b3261e;font-size:13px;margin-top:4px}.hp{position:absolute;left:-9999px}
.ic{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
.fab{position:fixed;right:16px;bottom:16px;display:flex;flex-direction:column;gap:10px;z-index:30}.fab a{width:48px;height:48px;border-radius:50%;display:grid;place-items:center;color:#fff;box-shadow:0 6px 16px rgba(11,10,61,.3)}.fab .call{background:var(--brand)}.fab .wa{background:#1fa855}
footer{background:var(--ink);color:#c7c9ee;font-size:14px;margin-top:40px}
footer .grid3{max-width:1100px;margin:0 auto;padding:44px 5vw 28px;display:grid;grid-template-columns:1.4fr 1fr 1.2fr;gap:40px}
footer b.h{display:block;color:#fff;font-family:'Noto Serif Armenian',serif;font-size:18px;margin-bottom:10px}
footer a{color:#c7c9ee;text-decoration:none}footer a:hover{color:#fff}footer .l{display:flex;gap:10px;align-items:center;margin:8px 0}footer .m a{display:block;margin:8px 0}
footer .soc{display:flex;gap:16px;margin-top:14px;flex-wrap:wrap}
footer .copy{border-top:1px solid #23225a;text-align:center;padding:16px 5vw;font-size:13px;color:#9b9dd0}
@media(max-width:800px){footer .grid3{grid-template-columns:1fr;gap:24px}nav{gap:16px}}
</style>
@stack('styles')
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>
<symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></symbol>
<symbol id="i-mail" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></symbol>
<symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>
<symbol id="i-chat" viewBox="0 0 24 24"><path d="M4 5h16v11H9l-5 4z"/></symbol>
</defs></svg>
@php $m = $c['ui']['menu'][$loc]; $items = [[$m[0], $u($loc), ''], [$m[1], $u($loc, 'about'), 'about'], [$m[2], $u($loc) . '#services', 'services'], [$m[3], $u($loc, 'contact'), 'contact']]; @endphp
<header class="top"><div class="bar">
  <a class="logo" href="{{ $u($loc) }}" aria-label="Cleanzy"><img src="/images/logo.png" alt="" width="26" height="34"><b>Cleanzy</b></a>
  <nav aria-label="Menu">@foreach($items as $it)<a href="{{ $it[1] }}" @class(['on' => $path === $it[2]])>{{ $it[0] }}</a>@endforeach</nav>
  <div class="right">
    <a class="acc" href="{{ $u($loc, 'account') }}">{{ config("order_ui.acc_my.$loc") }}</a>
    <div class="lang">@foreach(['hy' => 'ՀԱՅ', 'ru' => 'RU', 'en' => 'EN'] as $l => $lab)<a href="{{ $u($l, $path) }}" hreflang="{{ $l }}" @class(['on' => $l == $loc])>{{ $lab }}</a>@endforeach</div>
    <a class="btn sm" href="{{ $u($loc, 'order') }}">{{ $c['ui']['nav'][$loc][2] }}</a>
  </div>
</div></header>
<div class="page">@yield('content')</div>
<footer>
  <div class="grid3">
    <div><b class="h">Cleanzy</b><p style="margin:0;max-width:300px">{{ $c['ui']['desc'][$loc] }}</p></div>
    <div class="m"><b class="h">{{ $c['ui']['menu'][$loc][0] === 'Գլխավոր' ? 'Մենյու' : ($loc === 'ru' ? 'Меню' : 'Menu') }}</b>@foreach($items as $it)<a href="{{ $it[1] }}">{{ $it[0] }}</a>@endforeach</div>
    <div><b class="h">{{ $m[3] }}</b>
      <div class="l"><svg class="ic"><use href="#i-pin"/></svg>{{ $c['ui']['addr'][$loc] }}</div>
      <div class="l"><svg class="ic"><use href="#i-mail"/></svg><a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></div>
      <div class="l"><svg class="ic"><use href="#i-phone"/></svg><a href="tel:+37433340032">{{ $c['phone'] }}</a></div>
      <div class="soc">@foreach($c['social'] as $name => $link)@if($link)<a href="{{ $link }}" target="_blank" rel="noopener">{{ $name }}</a>@endif @endforeach</div>
    </div>
  </div>
  <div class="copy">© {{ date('Y') }} Cleanzy · {{ $c['ui']['rights'][$loc] }}</div>
</footer>
@php $wa = preg_replace('/\D/', '', $c['phone']); @endphp
<div class="fab"><a class="wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="WhatsApp"><svg class="ic" style="width:24px;height:24px"><use href="#i-chat"/></svg></a><a class="call" href="tel:+{{ $wa }}" aria-label="{{ $c['phone'] }}"><svg class="ic" style="width:24px;height:24px"><use href="#i-phone"/></svg></a></div>
<script>if ('serviceWorker' in navigator) navigator.serviceWorker.register('/sw.js').catch(() => {});</script>
</body></html>
