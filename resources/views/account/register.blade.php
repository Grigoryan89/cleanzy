@extends('layouts.site')
@section('content')
@php $t = fn ($k) => config("order_ui.$k.$loc"); $x = fn ($k) => config("cust_ui.$k.$loc"); @endphp
<div class="wrap" style="max-width:460px">
  <h1>{{ $t('register') }}</h1>
  @if(session('need'))<p class="box" role="status">{{ $x('need_account') }}</p>@endif
  @if($errors->has('login') && $errors->first('login') === 'blocked')<p class="err" role="alert">{{ $x('blocked') }}</p>@endif
  @if($errors->has('phone'))<p class="err" role="alert">{{ $errors->first('phone') === 'used' ? $t('phone_used') : $t('bad_phone') }}</p>@endif
  @if($errors->has('password'))<p class="err" role="alert">{{ $t('pw_rule') }}</p>@endif
  <form method="POST" action="{{ url('/register') }}" class="box">@csrf<input type="hidden" name="lang" value="{{ $loc }}">
    <p><label>{{ $t('name') }}<br><input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required></label></p>
    <p><label>{{ $t('phone') }}<br><input type="tel" inputmode="tel" pattern="[+0-9 ()\-]{9,22}" name="phone" value="{{ old('phone', '+374') }}" autocomplete="tel" required></label></p>
    <p><label>{{ $t('password') }}<br><input type="password" name="password" autocomplete="new-password" minlength="6" required></label></p>
    <p><label>{{ $t('password2') }}<br><input type="password" name="password_confirmation" autocomplete="new-password" required></label></p>
    <p style="font-size:14px"><label><input type="checkbox" name="marketing_ok" value="1" checked> {{ $x('marketing') }}</label></p>
    <button class="btn" style="border:0;cursor:pointer;font:inherit;font-weight:700">{{ $t('register') }}</button>
  </form>
  <p>{{ $t('has_acc') }} <a href="{{ $u($loc, 'login') }}">{{ $t('login') }}</a></p>
</div>
@endsection
