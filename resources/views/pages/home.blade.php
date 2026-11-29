@extends('layouts.site')
@section('content')
@php
  $ui = $c['ui']; $h = config('home'); $hero = \App\Support\SiteImage::get('hero'); $stats = $h['stats'][$loc] ?? [];
@endphp
<section class="hero3"><div class="in">
  <div>
    <div class="kick rv">{{ $h['kicker'][$loc] }}</div>
    <h1 class="rv d1">{{ $ui['h1'][$loc] }}</h1>
    <p class="lead rv d2">{{ $ui['lead'][$loc] }}</p>
    <div class="btns rv d3">
      <a class="btn light" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a>
      <a class="btn ghost" href="tel:+37433340032"><svg class="ic" style="vertical-align:-4px;margin-right:6px"><use href="#i-phone"/></svg>{{ $h['call'][$loc] }}</a>
    </div>
    <a class="scroll rv d3" href="#services">{{ $h['discover'][$loc] }}<i>↓</i></a>
  </div>
  <div class="frame rv d2">
    @if($hero)<div class="im"><img src="{{ $hero }}" alt=""></div>@endif
    @if(count($stats) > 1)<div class="badge a"><b>{{ $stats[0][0] }}</b><span>{{ $stats[0][1] }}</span></div><div class="badge b"><b>{{ $stats[1][0] }}</b><span>{{ $stats[1][1] }}</span></div>@endif
  </div>
</div></section>
@if($stats)
<div class="strip"><div class="in"><div class="box3 rv">
  @foreach($stats as $st)@php preg_match('/^(\d+)(.*)$/u', $st[0], $mm); @endphp<div><b @if($mm) data-count="{{ $mm[1] }}" data-suf="{{ $mm[2] }}" @endif>{{ $st[0] }}</b><span>{{ $st[1] }}</span></div>@endforeach
</div></div></div>
@endif
<section class="sec" id="services"><div class="in"><div class="kick rv">{{ $ui['services_title'][$loc] }}</div><h2 class="rv">{{ $ui['services_title'][$loc] }}</h2>
  <div class="cards">@foreach($c['services'] as $sl => $s)@include('partials.card', ['n' => $loop->iteration])@endforeach</div></div></section>
<section class="sec alt"><div class="in"><h2 class="rv">{{ $ui['why_title'][$loc] }}</h2><div class="rv">@include('partials.why')</div></div></section>
<section class="sec"><div class="in"><div class="kick rv">{{ $h['process_title'][$loc] }}</div><h2 class="rv">{{ $h['process_title'][$loc] }}</h2>
  <div class="proc">@foreach($ui['steps'][$loc] as $i => $st)<div class="st rv d{{ $i + 1 }}"><i>{{ sprintf('%02d', $i + 1) }}</i>{{ $st }}</div>@endforeach</div></div></section>
@include('partials.gallery')
@if($reviews->count())
<section class="sec alt"><div class="in"><h2 class="rv">{{ $h['reviews_title'][$loc] }}</h2>
  <div class="rev">@foreach($reviews as $i => $rv)<div class="rv d{{ ($i % 3) + 1 }}"><div class="stars">{{ str_repeat('★', $rv->stars) }}{{ str_repeat('☆', 5 - $rv->stars) }}</div><p>{{ $rv->text }}</p><b>{{ $rv->name }}</b></div>@endforeach</div></div></section>
@endif
<section class="sec"><div class="in" style="max-width:800px">@foreach($ui['faq'][$loc] as $f)<details class="rv"><summary>{{ $f[0] }}</summary><p>{{ $f[1] }}</p></details>@endforeach</div></section>
<section class="sec" style="padding-top:0"><div class="in"><div class="band rv"><h2>{{ $h['cta_title'][$loc] }}</h2><p>{{ $h['cta_text'][$loc] }}</p><a class="btn light" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a></div></div></section>
@endsection
