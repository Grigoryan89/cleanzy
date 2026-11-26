@extends('layouts.site')
@push('styles')<style>.ab{display:grid;grid-template-columns:1.2fr 1fr;gap:40px;align-items:center}.ab .pic{background:linear-gradient(135deg,#e8ebff,#b6bcf4);border-radius:24px;min-height:300px;display:grid;place-items:center;overflow:hidden}.ab .pic img.ph{width:100%;height:100%;object-fit:cover}.ab .pic img.big{height:210px;width:auto}@media(max-width:800px){.ab{grid-template-columns:1fr}}</style>@endpush
@section('content')
@php $ui = $c['ui']; $ph = null; foreach (['jpg', 'jpeg', 'webp', 'png'] as $e) if (file_exists(public_path("images/about.$e"))) { $ph = "/images/about.$e"; break; } @endphp
<section class="sec"><div class="in ab"><div><h1 style="font-size:clamp(30px,5vw,44px);margin:0 0 14px">{{ $ui['about_title'][$loc] }}</h1><p style="max-width:680px;color:var(--mute);font-size:18px">{{ $ui['about_text'][$loc] }}</p>
  <p><a class="btn" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a></p></div>
  <div class="pic">@if($ph)<img class="ph" src="{{ $ph }}" alt="">@else<img class="big" src="/images/logo.png" alt="Cleanzy">@endif</div></div></section>
<section class="sec alt"><div class="in"><h2>{{ $ui['why_title'][$loc] }}</h2>@include('partials.why')</div></section>
@endsection
