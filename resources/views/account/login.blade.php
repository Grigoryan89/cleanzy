@extends('layouts.site')
@section('content')
@php $t = fn ($k) => config("order_ui.$k.$loc"); $x = fn ($k) => config("cust_ui.$k.$loc"); @endphp
<div class="wrap" style="max-width:460px">
  <h1>{{ $t('login') }}</h1>
  @if(session('need'))<p class="box" role="status">{{ $x('need_account') }}</p>@endif
  @if($errors->has('login'))
    @php $e = $errors->first('login'); @endphp
    <p class="err" role="alert">
      @if($e === 'nouser'){{ $t('no_user') }} <a href="{{ $u($loc, 'register') }}">{{ $t('register') }}</a>
      @elseif($e === 'badphone'){{ $t('bad_phone') }}
      @elseif($e === 'blocked'){{ $x('blocked') }}
      @else{{ $t('bad_pass') }}@endif
    </p>
  @endif
  <form method="POST" action="{{ url('/login') }}" class="box">@csrf<input type="hidden" name="lang" value="{{ $loc }}">
    <p><label>{{ $t('phone') }}<br><input type="tel" inputmode="tel" pattern="[+0-9 ()\-]{9,22}" name="phone" value="{{ old('phone', '+374') }}" autocomplete="tel" required></label></p>
    <p><label>{{ $t('password') }}<br><input type="password" name="password" autocomplete="current-password" required></label></p>
    <button class="btn" style="border:0;cursor:pointer;font:inherit;font-weight:700">{{ $t('login') }}</button>
  </form>
  <p>{{ $t('no_acc') }} <a href="{{ $u($loc, 'register') }}">{{ $t('register') }}</a></p>
</div>
@endsection
