@extends('admin.layout')
@section('c')
<h1>Վիճակագրություն (վերջին 30 օր)</h1>
<div class="box">
  <div>Եզակի այցելուներ՝ վերջին 7 օր՝ <b>{{ $u7 }}</b> · վերջին 30 օր՝ <b>{{ $u30 }}</b></div>
  <div>Պատվերներ (30 օր)՝ <b>{{ $orders30 }}</b> · կատարված՝ <b>{{ $done30 }}</b> · եկամուտ (կատարվածների վերջնական գները)՝ <b>{{ number_format($revenue30, 0, '', ' ') }} Դ</b></div>
  @if($u30)<div>Այցելուից պատվերի անցում՝ <b>{{ round($orders30 / $u30 * 100, 1) }}%</b></div>@endif
</div>
@php $max = max(1, $days->max('v')); @endphp
<div class="box"><b>Օրական այցելուներ</b> (մուգ մասը՝ մուտք գործած հաճախորդներ)
  @foreach($days as $d)
  <div class="row" style="margin:4px 0"><span style="width:92px">{{ \Illuminate\Support\Carbon::parse($d->day)->format('d.m') }}</span>
    <span style="flex:1;background:#e3e6ff;border-radius:6px;height:16px;position:relative"><span style="position:absolute;inset:0 auto 0 0;width:{{ $d->v / $max * 100 }}%;background:#8b86ee;border-radius:6px"></span><span style="position:absolute;inset:0 auto 0 0;width:{{ $d->reg / $max * 100 }}%;background:#2a22c8;border-radius:6px"></span></span>
    <span style="width:90px;text-align:right">{{ $d->v }} ({{ $d->reg }})</span></div>
  @endforeach
</div>
<div class="box"><b>Ամենաշատ դիտվող էջեր</b>@foreach($pages as $p)<div class="row" style="justify-content:space-between"><code>{{ $p->path }}</code><span>{{ $p->n }}</span></div>@endforeach</div>
<p style="color:var(--mute)">Այցելուն հաշվվում է պատահական թվով cookie-ով, IP հասցե կամ անձնական տվյալ չի պահվում։ Բոտերը չեն հաշվվում։</p>
@endsection
