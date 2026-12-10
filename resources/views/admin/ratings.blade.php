@extends('admin.layout')
@section('c')
<h1>Գնահատականներ</h1>
<div class="box"><b>Ծառայության միջին գնահատական՝ {{ $serviceAvg ? round($serviceAvg, 2) : '—' }}/5</b>
  @foreach($avg as $a)<div class="row" style="justify-content:space-between"><span>{{ $workers[$a->worker_id]->name ?? 'աշխատող #' . $a->worker_id }}</span><span>★ {{ round($a->a, 2) }} ({{ $a->n }} գնահատական)</span></div>@endforeach</div>
@forelse($ratings as $r)
@php $o = $orders[$r->order_id] ?? null; @endphp
<div class="o"><b>{{ str_repeat('★', $r->service_stars) }}{{ str_repeat('☆', 5 - $r->service_stars) }}</b> · պատվեր #{{ $r->order_id }} @if($o)· {{ $o->name }} · {{ $o->date->format('d.m.Y') }}@endif <code>{{ $r->created_at->format('d.m.Y') }}</code>
  @foreach($perOrder[$r->order_id] ?? [] as $wr)<div>{{ $workers[$wr->worker_id]->name ?? '—' }}՝ {{ str_repeat('★', $wr->stars) }}</div>@endforeach
  @if($r->comment)<p style="margin:8px 0">{{ $r->comment }}</p>
  <form method="POST" action="{{ url('/admin/ratings/' . $r->id . '/publish') }}" onsubmit="return confirm('Ցուցադրե՞լ կայքի գլխավոր էջում որպես կարծիք։')">@csrf<button class="g">Ցուցադրել կայքում որպես կարծիք</button></form>@endif</div>
@empty<p>Գնահատականներ դեռ չկան։ Հաճախորդը կարող է գնահատել պատվերի հաջորդ օրվանից, երբ այն նշված է «Կատարված»։</p>@endforelse
@endsection
