@extends('layouts.site')
@section('content')
@php $t = fn ($k) => config("order_ui.$k.$loc"); @endphp
<div class="wrap" style="max-width:460px">
  <h1>{{ $t('login') }}</h1>
  @if($errors->has('login'))<p class="err" role="alert">{{ $t('bad_login') }}</p>@endif
  <form method="POST" action="{{ url('/login') }}" class="box">@csrf<input type="hidden" name="lang" value="{{ $loc }}">
    <p><label>{{ $t('phone') }}<br><input type="tel" inputmode="tel" pattern="[+0-9 ()\-]{9,22}" name="phone" value="{{ old('phone', '+374') }}" autocomplete="tel" required></label></p>
    <p><label>{{ $t('password') }}<br><input type="password" name="password" autocomplete="current-password" required></label></p>
    <button class="btn" style="border:0;cursor:pointer;font:inherit;font-weight:700">{{ $t('login') }}</button>
  </form>
  <p>{{ $t('no_acc') }} <a href="{{ $u($loc, 'register') }}">{{ $t('register') }}</a></p>
</div>
@endsection
