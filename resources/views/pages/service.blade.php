@extends('layouts.site')
@section('content')
@php
  $ui = $c['ui']; $sl = $slug; $img = null;
  foreach (['jpg', 'jpeg', 'webp', 'png', 'svg'] as $ext) if (file_exists(public_path("images/services/$sl.$ext"))) { $img = "/images/services/$sl.$ext"; break; }
@endphp
<div class="wrap">
  @if($img)<img src="{{ $img }}" alt="" style="width:100%;max-height:340px;object-fit:cover;border-radius:20px;margin-bottom:22px">@endif
  <h1 style="margin:0 0 8px">{{ $s['name'][$loc] }}</h1><p style="color:var(--mute);font-size:18px;margin-top:0">{{ $s['lead'][$loc] }}</p>
  <div class="box"><b>{{ $ui['price'][$loc] }}</b><br>{{ \App\Services\Pricing::fill($s['price'][$loc], $loc) }}</div>
  <h2>{{ $ui['in'][$loc] }}</h2><ul>@foreach($s['in'][$loc] as $i)<li>{{ $i }}</li>@endforeach</ul>
  @if(count($s['out'][$loc]))<h2>{{ $ui['out'][$loc] }}</h2><ul>@foreach($s['out'][$loc] as $i)<li>{{ $i }}</li>@endforeach</ul>@endif
  <p><a class="btn" href="{{ $u($loc, 'order') }}">{{ $ui['cta'][$loc] }}</a></p>
</div>
@endsection
