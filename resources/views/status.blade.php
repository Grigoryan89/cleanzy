@extends('layouts.site')
@section('content')
@php $t = fn ($k) => config("order_ui.$k.$loc"); $tbd = ['hy' => 'կճշտվի զանգով կամ նկարով', 'ru' => 'уточним по звонку или фото', 'en' => 'to be confirmed by phone or photo'][$loc]; @endphp
<div class="wrap">
  <h1>{{ $t('thanks') }}</h1>
  <div class="box">
    <p><b>{{ $t('order_no') }}{{ $o->id }}</b> · {{ $o->date->format('d.m.Y') }} {{ $o->time }}</p>
    <p>{{ $t('status') }}: <b>{{ $t('st_' . $o->status) }}</b></p>
    <p>{{ $t('est') }}: @if($o->estimate > 0){{ $o->estimate_from ? $t('from') . ' ' : '' }}{{ number_format($o->estimate, 0, '', ' ') }} Դ @else{{ $tbd }}@endif</p>
    @if($o->final_price !== null)<p>{{ $t('final_price') }}: <b>{{ number_format($o->final_price, 0, '', ' ') }} Դ</b></p>@else<p>{{ $t('final_note') }}</p>@endif
    @include('partials.order_actions')
  </div>
  <p><a href="{{ $u($loc) }}">{{ $t('back') }}</a></p>
</div>
@endsection
