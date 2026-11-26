@extends('layouts.site')
@push('styles')
<style>
.hero2{padding:56px 0 30px}.hero2 .in{display:grid;grid-template-columns:1.05fr 1fr;gap:44px;align-items:center}
.hero2 h1{font-size:clamp(32px,5vw,54px);margin:0 0 16px}.hero2 p.lead{color:var(--mute);font-size:18px;max-width:520px;margin:0 0 26px}
.btns{display:flex;gap:12px;flex-wrap:wrap}.btn.ghost{background:#fff;color:var(--ink);border:1px solid var(--line)}.btn.ghost:hover{background:var(--tint)}
.stats{display:flex;gap:36px;margin-top:34px;flex-wrap:wrap}.stats b{display:block;font:700 28px 'Noto Serif Armenian',serif;color:var(--brand)}.stats span{font-size:13px;color:var(--mute)}
.heroimg{background:#dcdfff;border-radius:32px;padding:14px;box-shadow:0 22px 46px rgba(42,34,200,.18)}.heroimg img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:22px}
.steps3{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px;counter-reset:s}.steps3 div{background:#fff;border:1px solid var(--line);border-radius:18px;padding:22px}
.steps3 div:before{counter-increment:s;content:counter(s);display:grid;place-items:center;width:38px;height:38px;border-radius:50%;background:var(--brand);color:#fff;font-weight:700;margin-bottom:12px}
.band{background:var(--brand);color:#fff;border-radius:28px;padding:40px 24px;text-align:center}.band h2{margin:0 0 18px;color:#fff}.band .btn{background:#fff;color:var(--brand)}.band .btn:hover{background:var(--tint)}
@media(max-width:800px){.hero2 .in{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
@php
  $ui = $c['ui']; $hero = null; $h = config('home');
  foreach (['jpg', 'jpeg', 'webp', 'png', 'svg'] as $e) if (file_exists(public_path("images/hero.$e"))) { $hero = "/images/hero.$e"; break; }
@endphp
<section class="hero2"><div class="in">
  <div>
    <h1>{{ $ui['h1'][$loc] }}</h1>
    <p class="lead">{{ $ui['lead'][$loc] }}</p>
    <div class="btns">
      <a class="btn" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a>
      <a class="btn ghost" href="tel:+37433340032"><svg class="ic" style="vertical-align:-4px;margin-right:6px"><use href="#i-phone"/></svg>{{ $h['call'][$loc] }}</a>
    </div>
    @if(!empty($h['stats']))<div class="stats">@foreach($h['stats'][$loc] as $st)<div><b>{{ $st[0] }}</b><span>{{ $st[1] }}</span></div>@endforeach</div>@endif
  </div>
  @if($hero)<div class="heroimg"><img src="{{ $hero }}" alt=""></div>@endif
</div></section>
<section class="sec" id="services"><div class="in"><h2>{{ $ui['services_title'][$loc] }}</h2>
  <div class="cards">@foreach($c['services'] as $sl => $s)@include('partials.card')@endforeach</div></div></section>
<section class="sec alt"><div class="in"><h2>{{ $ui['why_title'][$loc] }}</h2>@include('partials.why')</div></section>
<section class="sec"><div class="in"><h2>{{ $ui['how'][$loc] }}</h2>
  <div class="steps3">@foreach($ui['steps'][$loc] as $st)<div>{{ $st }}</div>@endforeach</div>
  <div style="margin-top:34px;max-width:800px">@foreach($ui['faq'][$loc] as $f)<details><summary>{{ $f[0] }}</summary><p>{{ $f[1] }}</p></details>@endforeach</div>
</div></section>
<section class="sec" style="padding-top:0"><div class="in"><div class="band"><h2>{{ $h['cta_title'][$loc] }}</h2><a class="btn" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a></div></div></section>
@endsection
