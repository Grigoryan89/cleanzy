@php $img = \App\Support\SiteImage::get('svc_' . $sl); @endphp
<a class="svc rv d{{ ($n % 3) + 1 }}" href="{{ $u($loc, "services/$sl") }}">
  <div class="ph fx">@if($img)<img src="{{ $img }}" alt="" loading="lazy">@endif<span class="num">{{ sprintf('%02d', $n) }}</span></div>
  <div class="tx"><h3>{{ $s['name'][$loc] }}</h3><p>{{ $s['lead'][$loc] }}</p>
    <div class="pr"><span>{{ \App\Services\Pricing::fill($s['from'][$loc], $loc) }}</span><span class="go" aria-hidden="true">→</span></div></div>
</a>
