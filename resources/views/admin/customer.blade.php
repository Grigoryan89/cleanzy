@extends('admin.layout')
@section('c')
<h1>{{ $u->name }} <small style="color:var(--mute)">+{{ $u->phone }}</small></h1>
<div class="row" style="margin-bottom:12px"><a class="b" href="https://wa.me/{{ $u->phone }}" target="_blank" rel="noopener">WhatsApp</a><a class="b" href="tel:+{{ $u->phone }}">Զանգել</a>
  <form method="POST" action="{{ url('/admin/customers/' . $u->id . '/block') }}">@csrf<button class="g">{{ $u->blocked ? 'Արգելաբացել' : 'Արգելափակել' }}</button></form>
  <form method="POST" action="{{ url('/admin/customers/' . $u->id . '/delete') }}" onsubmit="return confirm('Ջնջե՞լ հաշիվը։ Պատվերները կմնան պատմության մեջ։')">@csrf<button class="d">Ջնջել հաշիվը</button></form>
  @if($u->blocked)<span class="tag r">արգելափակված է (չի կարող մուտք գործել և պատվիրել)</span>@endif @if($u->email)<span class="tag">{{ $u->email }}</span>@endif</div>
<h2>Հաղորդագրություններ</h2>
<div class="box" style="max-height:360px;overflow:auto">@forelse($chat as $m)
  <div style="margin:8px 0;text-align:{{ $m->from_admin ? 'right' : 'left' }}"><span style="display:inline-block;max-width:80%;padding:8px 12px;border-radius:14px;background:{{ $m->from_admin ? '#2a22c8' : '#e3e6ff' }};color:{{ $m->from_admin ? '#fff' : '#0b0a3d' }}">{{ $m->body }}</span><br><code>{{ $m->from_admin ? 'դու' : 'հաճախորդ' }} · {{ $m->created_at->format('d.m H:i') }}</code></div>
@empty<p style="color:var(--mute);margin:0">Դեռ հաղորդագրություն չկա։</p>@endforelse</div>
<form method="POST" action="{{ url('/admin/customers/' . $u->id . '/reply') }}" class="row">@csrf<input name="body" placeholder="Պատասխան հաճախորդին" maxlength="1000" required style="flex:1;min-width:220px"><button>Ուղարկել</button></form>
<p style="color:var(--mute);font-size:13px">Պատասխանը հաճախորդը տեսնում է իր անձնական էջում։ Եթե ուզում ես, որ անմիջապես իմանա, գրիր նաև WhatsApp-ով։</p>
<h2>Պատվերներ</h2>
@forelse($orders as $o)<div class="o s-{{ $o->status }}"><b>#{{ $o->id }} · {{ $o->date->format('d.m.Y') }} {{ $o->time }}</b> {{ $o->summary() }} @if($o->final_price !== null)· <b>{{ number_format($o->final_price, 0, '', ' ') }} Դ</b>@endif</div>
@empty<p style="color:var(--mute)">Պատվերներ չկան։</p>@endforelse
@endsection
