@extends('layouts.site')
@section('content')
@php $t = fn ($k) => config("order_ui.$k.$loc"); $x = fn ($k) => config("cust_ui.$k.$loc"); $tbd = ['hy' => 'կճշտվի', 'ru' => 'уточним', 'en' => 'to be confirmed'][$loc]; @endphp
<div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap"><h1 style="margin:0">{{ $t('acc_my') }}</h1>
    <form method="POST" action="{{ url('/logout') }}">@csrf<button class="btn" style="border:0;cursor:pointer;font:inherit">{{ $t('logout') }}</button></form></div>
  <p>{{ auth()->user()->name }} · +{{ auth()->user()->phone }}</p>
  @forelse($orders as $o)
  @php $workers = $workersById->only($o->workers ?? []); $rated = in_array($o->id, $ratedIds); @endphp
  <div class="box">
    <b>{{ $t('order_no') }}{{ $o->id }}</b> · {{ $o->date->format('d.m.Y') }} {{ $o->time }}<br>
    {{ $t('status') }}: {{ $t('st_' . $o->status) }}<br>
    @if($o->final_price !== null){{ $t('final_price') }}: <b>{{ number_format($o->final_price, 0, '', ' ') }} Դ</b>@else{{ $t('est') }}: @if($o->estimate > 0){{ $o->estimate_from ? $t('from') . ' ' : '' }}{{ number_format($o->estimate, 0, '', ' ') }} Դ @else{{ $tbd }}@endif @endif
    @include('partials.order_actions')
    <p style="margin:10px 0 0"><a class="btn" href="{{ url('/account/repeat/' . $o->id) }}?l={{ $loc }}">{{ $t('repeat') }}</a></p>
  </div>
  @empty<p>{{ $t('no_orders') }}</p>@endforelse
  <p><a class="btn" href="{{ $u($loc, 'order') }}">{{ $t('title') }}</a></p>

  <h2 id="profile" style="margin-top:36px">{{ $x('profile_title') }}</h2>
  @if(session('saved'))<p style="color:#1a8a3c">{{ $x('saved') }}</p>@endif
  @if($errors->has('email'))<p class="err">{{ $errors->first('email') }}</p>@endif
  <form method="POST" action="{{ url('/account/profile') }}" class="box">@csrf<input type="hidden" name="lang" value="{{ $loc }}">
    <p style="margin-top:0"><label>{{ $x('email_label') }}<br><input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" autocomplete="email"></label></p>
    <p style="font-size:14px"><label><input type="checkbox" name="marketing_ok" value="1" @checked(old('marketing_ok', auth()->user()->marketing_ok))> {{ $x('marketing') }}</label></p>
    <p style="color:var(--mute);font-size:13px">{{ $x('email_hint') }}</p>
    <button class="btn" style="border:0;cursor:pointer;font:inherit;font-weight:700">{{ $x('save') }}</button>
  </form>

  <h2 id="chat" style="margin-top:36px">{{ $x('chat_title') }}</h2>
  <p style="color:var(--mute);font-size:14px">{{ $x('chat_hint') }}</p>
  <div class="box" style="max-height:340px;overflow:auto">
    @forelse($chat as $m)
    <div style="margin:8px 0;text-align:{{ $m->from_admin ? 'left' : 'right' }}"><span style="display:inline-block;max-width:80%;padding:8px 12px;border-radius:14px;background:{{ $m->from_admin ? '#e3e6ff' : '#2a22c8' }};color:{{ $m->from_admin ? '#0b0a3d' : '#fff' }}">{{ $m->body }}</span><br><small style="color:var(--mute)">{{ $m->from_admin ? $x('chat_us') : $x('chat_you') }} · {{ $m->created_at->format('d.m H:i') }}</small></div>
    @empty<p style="color:var(--mute);margin:0">—</p>@endforelse
  </div>
  <form method="POST" action="{{ url('/account/chat') }}" style="display:flex;gap:8px">@csrf<input type="hidden" name="lang" value="{{ $loc }}">
    <input type="text" name="body" placeholder="{{ $x('chat_ph') }}" maxlength="1000" required style="flex:1"><button class="btn">{{ $x('chat_send') }}</button></form>
</div>
@endsection
