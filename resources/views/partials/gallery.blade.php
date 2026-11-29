@if($gallery->count())
<section class="sec"><div class="in"><div class="kick rv">{{ config("home.work_title.$loc") }}</div><h2 class="rv">{{ config("home.work_title.$loc") }}</h2>
  <div class="gal">@foreach($gallery as $i => $g)
    <figure class="gl fx rv d{{ ($i % 3) + 1 }}" data-type="{{ $g->type }}" data-src="{{ asset('storage/' . $g->path) }}" tabindex="0" role="button" aria-label="{{ $g->caption ?: 'Cleanzy' }}">
      @if($g->type === 'video')<video src="{{ asset('storage/' . $g->path) }}#t=0.1" muted preload="metadata" playsinline></video><span class="play">▶</span>@else<img src="{{ asset('storage/' . $g->path) }}" alt="{{ $g->caption }}" loading="lazy">@endif
      <figcaption><i>{{ sprintf('%02d', $i + 1) }}</i>{{ $g->caption }}</figcaption>
    </figure>@endforeach</div></div></section>
@endif
