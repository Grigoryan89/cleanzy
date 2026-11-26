@php
  $img = null;
  foreach (['jpg', 'jpeg', 'webp', 'png', 'svg'] as $ext) if (file_exists(public_path("images/services/$sl.$ext"))) { $img = "/images/services/$sl.$ext"; break; }
@endphp
<a class="svc" href="{{ $u($loc, "services/$sl") }}">
  <div class="ph">@if($img)<img src="{{ $img }}" alt="" loading="lazy">@endif</div>
  <div class="tx"><h3>{{ $s['name'][$loc] }}</h3><div class="pr"><span><b>{{ \App\Services\Pricing::fill($s['from'][$loc], $loc) }}</b></span><span aria-hidden="true">→</span></div></div>
</a>
