@extends('layouts.site')
@section('content')
@php $t = fn ($k) => config("order_ui.$k.$loc"); $tbd = ['hy' => 'կճշտվի', 'ru' => 'уточним', 'en' => 'to be confirmed'][$loc]; @endphp
<div class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap"><h1 style="margin:0">{{ $t('acc_my') }}</h1>
    <form method="POST" action="{{ url('/logout') }}">@csrf<button class="btn" style="border:0;cursor:pointer;font:inherit">{{ $t('logout') }}</button></form></div>
  <p>{{ auth()->user()->name }} · +{{ auth()->user()->phone }}</p>
  <p style="color:var(--mute);font-size:14px">{{ $t('acc_note') }}</p>
  @forelse($orders as $o)
  <div class="box">
    <b>{{ $t('order_no') }}{{ $o->id }}</b> · {{ $o->date->format('d.m.Y') }} {{ $o->time }}<br>
    {{ $t('status') }}: {{ $t('st_' . $o->status) }}<br>
    @if($o->final_price !== null){{ $t('final_price') }}: <b>{{ number_format($o->final_price, 0, '', ' ') }} Դ</b>@else{{ $t('est') }}: @if($o->estimate > 0){{ $o->estimate_from ? $t('from') . ' ' : '' }}{{ number_format($o->estimate, 0, '', ' ') }} Դ @else{{ $tbd }}@endif @endif
    <p style="margin:10px 0 0"><a class="btn" href="{{ url('/account/repeat/' . $o->id) }}?l={{ $loc }}">{{ $t('repeat') }}</a></p>
  </div>
  @empty<p>{{ $t('no_orders') }}</p>@endforelse
  <p><a class="btn" href="{{ $u($loc, 'order') }}">{{ $t('title') }}</a></p>
</div>
@endsection
