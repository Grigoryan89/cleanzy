@extends('layouts.site')
@section('content')
@php $ui = $c['ui']; $h = config('home'); $img = \App\Support\SiteImage::get('svc_' . $slug); $quote = $s['quote'] ?? false; @endphp
<section class="banner">@if($img)<div class="bgi" style="background-image:url('{{ $img }}')"></div>@endif
  <div class="in"><div class="kick" style="color:#9aa0ff">{{ $ui['services_title'][$loc] }}</div><h1>{{ $s['name'][$loc] }}</h1><p>{{ $s['lead'][$loc] }}</p></div></section>
<div class="wrap" style="max-width:900px">
  <div class="box rv"><b>{{ $ui['price'][$loc] }}</b><br>{{ \App\Services\Pricing::fill($s['price'][$loc], $loc) }}</div>
  <h2 class="rv">{{ $ui['in'][$loc] }}</h2><ul class="chk rv">@foreach($s['in'][$loc] as $i)<li>{{ $i }}</li>@endforeach</ul>
  @if(count($s['out'][$loc]))<h2 class="rv">{{ $ui['out'][$loc] }}</h2><ul class="rv">@foreach($s['out'][$loc] as $i)<li>{{ $i }}</li>@endforeach</ul>@endif
  <p class="btns" style="display:flex;gap:12px;flex-wrap:wrap">
    @if($quote)<a class="btn" href="{{ $u($loc, 'contact') }}">{{ $h['quote_btn'][$loc] }}</a><a class="btn" style="background:#fff;color:var(--ink);border:1px solid var(--line)" href="tel:+37433340032">{{ $h['call'][$loc] }}</a>
    @else<a class="btn" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a>@endif</p>
</div>
@include('partials.gallery')
@endsection
