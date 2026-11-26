@extends('layouts.site')
@push('styles')<style>.cg{display:grid;grid-template-columns:1fr 1fr;gap:36px;align-items:start}.cg .card{background:#fff;border:1px solid var(--line);border-radius:22px;padding:24px}@media(max-width:800px){.cg{grid-template-columns:1fr}}</style>@endpush
@section('content')
@php $ui = $c['ui']; $t = fn ($k) => config("order_ui.$k.$loc"); @endphp
<section class="sec"><div class="in"><div class="cg">
  <div>
    <h1 style="font-size:clamp(30px,5vw,46px);margin:0 0 18px">{{ $ui['contact_title'][$loc] }}</h1>
    <p style="display:flex;gap:12px;align-items:center;color:var(--brand)"><svg class="ic"><use href="#i-pin"/></svg><span style="color:var(--ink)">{{ $ui['addr'][$loc] }}</span></p>
    <p style="display:flex;gap:12px;align-items:center;color:var(--brand)"><svg class="ic"><use href="#i-phone"/></svg><a style="color:var(--ink);text-decoration:none" href="tel:+37433340032">{{ $c['phone'] }}</a></p>
    <p style="color:var(--mute);margin-top:-6px">{{ $ui['hours'][$loc] }}</p>
    <p style="display:flex;gap:12px;align-items:center;color:var(--brand)"><svg class="ic"><use href="#i-mail"/></svg><a style="color:var(--ink);text-decoration:none" href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></p>
    <iframe title="Yerevan" src="https://www.google.com/maps?q=Yerevan,Armenia&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" style="border:0;width:100%;height:270px;border-radius:18px;margin-top:10px"></iframe>
  </div>
  <form method="POST" action="{{ url('/contact') }}" class="card">@csrf
    <input type="hidden" name="lang" value="{{ $loc }}"><input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
    @if(session('sent'))<p class="box" role="status" style="margin-top:0">{{ $ui['c_thanks'][$loc] }}</p>@endif
    @if($errors->any())<p class="err" role="alert">{{ $t('check') }}</p>@endif
    <p><label>{{ $t('name') }}<br><input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required></label></p>
    <p><label>{{ $t('phone') }}<br><input type="tel" inputmode="tel" pattern="[+0-9 ()\-]{9,22}" name="phone" value="{{ old('phone', '+374') }}" autocomplete="tel" required></label>@if($errors->has('phone'))<span class="err">{{ $t('bad_phone') }}</span>@endif</p>
    <p><label>{{ $ui['c_email'][$loc] }}<br><input type="email" name="email" value="{{ old('email') }}" autocomplete="email"></label></p>
    <p><label>{{ $ui['c_msg'][$loc] }}<br><textarea name="message" required>{{ old('message') }}</textarea></label></p>
    <button class="btn" style="width:100%">{{ $ui['c_send'][$loc] }}</button>
  </form>
</div></div></section>
@endsection
