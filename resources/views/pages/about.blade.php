@extends('layouts.site')
@section('content')
@php $ui = $c['ui']; $h = config('home'); $ph = \App\Support\SiteImage::get('about'); @endphp
<section class="sec"><div class="in" style="display:grid;grid-template-columns:1.1fr 1fr;gap:44px;align-items:center">
  <div><div class="kick rv">{{ $ui['about_title'][$loc] }}</div><h1 class="rv d1" style="font-size:clamp(30px,5vw,46px);margin:0 0 16px">{{ $ui['about_title'][$loc] }}</h1>
    <p class="rv d2" style="color:var(--mute);font-size:18px">{{ $ui['about_text'][$loc] }}</p><p class="rv d3"><a class="btn" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a></p></div>
  <div class="frame rv d2" style="background:#dcdfff;border:0"><div class="im fx" style="background:linear-gradient(135deg,#e8ebff,#b6bcf4);display:grid;place-items:center">@if($ph)<img src="{{ $ph }}" alt="" style="animation:none">@else<img src="/images/logo.png" alt="Cleanzy" style="width:auto;height:70%;animation:none">@endif</div></div>
</div></section>
<section class="sec alt"><div class="in"><h2 class="rv">{{ $ui['why_title'][$loc] }}</h2><div class="rv">@include('partials.why')</div></div></section>
@if($team->count())
<section class="sec"><div class="in"><h2 class="rv">{{ $h['team_title'][$loc] }}</h2>
  <div class="team">@foreach($team as $i => $w)<div class="m rv d{{ ($i % 3) + 1 }}"><div class="ph fx">@if($w->photo)<img src="{{ asset('storage/' . $w->photo) }}" alt="{{ $w->name }}" loading="lazy">@else{{ mb_substr($w->name, 0, 1) }}@endif</div><div class="t"><b>{{ $w->name }}</b>@if($w->role)<br><small>{{ $w->role }}</small>@endif</div></div>@endforeach</div></div></section>
@endif
@include('partials.gallery')
@endsection
