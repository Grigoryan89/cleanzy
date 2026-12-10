@extends('admin.layout')
@section('c')
<h1>Հաճախորդներ (գրանցված հաշիվներ)</h1>
<p style="color:var(--mute)">Նոր գրանցման մասին ծանուցում գալիս է էլ. փոստով (և Telegram-ով, եթե միացված է)։ Այստեղ կարող ես բացել հաճախորդին, գրել նրան, արգելափակել կամ ջնջել հաշիվը։</p>
@forelse($users as $u)
<div class="o row" style="justify-content:space-between;{{ $u->blocked ? 'opacity:.6' : '' }}">
  <span><b><a href="{{ url('/admin/customers/' . $u->id) }}">{{ $u->name }}</a></b> · +{{ $u->phone }} <code>{{ $u->created_at?->format('d.m.Y') }}</code>
    <span class="tag">պատվեր՝ {{ $orderCount[$u->id] ?? 0 }}</span>@if($u->blocked)<span class="tag r">արգելափակված</span>@endif @if(($unread[$u->id] ?? 0) > 0)<span class="tag r">նոր հաղորդագրություն՝ {{ $unread[$u->id] }}</span>@endif @if($u->marketing_ok)<span class="tag">հիշեցումներ՝ այո</span>@endif @if($u->email)<span class="tag">{{ $u->email }}</span>@endif</span>
  <span class="row"><form method="POST" action="{{ url('/admin/customers/' . $u->id . '/block') }}">@csrf<button class="g">{{ $u->blocked ? 'Արգելաբացել' : 'Արգելափակել' }}</button></form>
  <form method="POST" action="{{ url('/admin/customers/' . $u->id . '/delete') }}" onsubmit="return confirm('Ջնջե՞լ {{ $u->name }}-ի հաշիվը։ Նրա պատվերները կմնան պատմության մեջ, բայց կանջատվեն հաշվից։')">@csrf<button class="d">Ջնջել</button></form></span>
</div>
@empty<p>Հաճախորդներ դեռ չկան։</p>@endforelse
@endsection
