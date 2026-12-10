@php
  $x = fn ($k) => config("cust_ui.$k.$loc");
  $canRate = \App\Support\OrderFlags::canRate($o, $rated);
  $canCancel = \App\Support\OrderFlags::canCancel($o);
@endphp
@once
<style>.stars-in{display:inline-flex;flex-direction:row-reverse;gap:2px}.stars-in input{position:absolute;opacity:0}.stars-in label{font-size:30px;line-height:1;color:#c9cdf0;cursor:pointer}
.stars-in input:checked~label,.stars-in label:hover,.stars-in label:hover~label{color:#f0a800}.stars-in input:focus-visible+label{outline:2px solid var(--brand)}
.rate textarea{width:100%;height:70px;padding:8px;border:1px solid var(--line);border-radius:10px;font:inherit}</style>
@endonce
@if($workers->count() && in_array($o->status, ['price_confirmed', 'done']))
<div style="display:flex;gap:14px;flex-wrap:wrap;margin:12px 0;align-items:center"><b>{{ $x('who') }}՝</b>
  @foreach($workers as $w)<div style="display:flex;align-items:center;gap:8px">
    @if($w->photo)<img src="{{ asset('storage/' . $w->photo) }}" alt="" style="width:44px;height:44px;border-radius:50%;object-fit:cover">@else<span style="width:44px;height:44px;border-radius:50%;background:var(--tint);display:grid;place-items:center;font-weight:700;color:var(--brand)">{{ mb_substr($w->name, 0, 1) }}</span>@endif
    <span>{{ $w->name }}</span></div>@endforeach</div>
@endif
@if($o->status === 'cancelled')<p class="err">{{ $x('cancelled_msg') }}</p>@endif
@if($canCancel)
<form method="POST" action="{{ url('/order/' . $o->token . '/cancel') }}" onsubmit="return confirm(@json($x('cancel_confirm')))" style="margin-top:10px">@csrf
  <button class="btn" style="background:#fff;color:#b3261e;border:1px solid #b3261e;box-shadow:none">{{ $x('cancel') }}</button></form>
@endif
@if($canRate)
<form method="POST" action="{{ url('/order/' . $o->token . '/rate') }}" class="rate" style="margin-top:14px;border-top:1px solid var(--line);padding-top:14px">@csrf
  <b>{{ $x('rate_title') }}</b>
  <p style="margin:10px 0 2px">{{ $x('rate_service') }}</p>
  <div class="stars-in">@for($i = 5; $i >= 1; $i--)<input type="radio" id="s{{ $o->id }}_{{ $i }}" name="service_stars" value="{{ $i }}" required><label for="s{{ $o->id }}_{{ $i }}" title="{{ $i }}">★</label>@endfor</div>
  @foreach($workers as $w)
  <p style="margin:10px 0 2px">{{ $x('rate_worker') }} <b>{{ $w->name }}</b></p>
  <div class="stars-in">@for($i = 5; $i >= 1; $i--)<input type="radio" id="w{{ $o->id }}_{{ $w->id }}_{{ $i }}" name="worker_stars[{{ $w->id }}]" value="{{ $i }}"><label for="w{{ $o->id }}_{{ $w->id }}_{{ $i }}" title="{{ $i }}">★</label>@endfor</div>
  @endforeach
  <p style="margin:12px 0 4px">{{ $x('rate_comment') }}</p><textarea name="comment" maxlength="1000"></textarea>
  <p><button class="btn">{{ $x('rate_send') }}</button></p>
</form>
@elseif($rated)<p class="ok" style="color:#1a8a3c">{{ $x('rate_thanks') }}</p>
@elseif($o->status === 'done')<p style="color:var(--mute);font-size:14px">{{ $x('rate_later') }}</p>
@endif
