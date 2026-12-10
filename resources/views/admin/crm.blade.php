@extends('admin.layout')
@section('c')
<h1>CRM · հաճախորդների բազա <small style="color:var(--mute)">({{ $total }})</small></h1>
@if(session('deleted') !== null)<div class="box"><b class="ok">Ջնջվեց Excel-ից ներմուծված հաճախորդներ՝ {{ session('deleted') }}։</b></div>@endif
@if(session('imported'))@php $im = session('imported'); @endphp
<div class="box"><b class="ok">Ներմուծումն ավարտվեց։</b> Կարդացված տողեր՝ {{ $im['rows'] }}, բազայում հաճախորդներ՝ {{ $im['contacts'] }}։
  @if(count($im['skipped']))<br><b style="color:#b3261e">Բաց թողնված տողեր (ճիշտ հայկական հեռախոսահամար չկա)՝ {{ count($im['skipped']) }}</b><br><code>{{ implode(' | ', array_slice($im['skipped'], 0, 15)) }}{{ count($im['skipped']) > 15 ? ' …' : '' }}</code>@endif</div>
@endif
<form method="GET" class="row" style="margin-bottom:12px"><input name="q" value="{{ request('q') }}" placeholder="Որոնել անունով, հեռախոսով, հասցեով" style="min-width:260px"><button>Որոնել</button>
  <a class="b" href="{{ url('/admin/crm-import') }}" style="margin-left:auto">⬆ Ներմուծել Excel-ից (CSV)</a><a class="b" href="{{ url('/admin/reminders') }}">Հիշեցումներ</a></form>
@forelse($contacts as $c)
<div class="o">
  <div class="row" style="justify-content:space-between"><span><b>{{ $c->name ?: '—' }}</b> · <a href="https://wa.me/{{ $c->phone }}" target="_blank" rel="noopener">+{{ $c->phone }}</a>
    @if($c->last_date)<span class="tag">վերջին՝ {{ $c->last_date->format('d.m.Y') }}</span>@endif <span class="tag">պատվեր՝ {{ $c->orders_count }}</span>
    @if($c->total_spent)<span class="tag">{{ number_format($c->total_spent, 0, '', ' ') }} Դ</span>@endif @if(!$c->remind)<span class="tag r">հիշեցում չի ստանում</span>@endif</span>
    <form method="POST" action="{{ url('/admin/crm/' . $c->id . '/delete') }}" onsubmit="return confirm('Ջնջե՞լ հաճախորդին բազայից։')">@csrf<button class="d" style="padding:3px 10px">Ջնջել</button></form></div>
  @if($c->last_service)<div style="color:var(--mute);font-size:13px">{{ $c->last_service }}</div>@endif
  <form method="POST" action="{{ url('/admin/crm/' . $c->id) }}" class="row" style="margin-top:6px">@csrf
    <input name="name" value="{{ $c->name }}" placeholder="Անուն" style="width:150px"><input name="address" value="{{ $c->address }}" placeholder="Հասցե" style="flex:1;min-width:180px">
    <input name="notes" value="{{ $c->notes }}" placeholder="Նշումներ" style="flex:1;min-width:180px"><label class="w"><input type="checkbox" name="remind" value="1" @checked($c->remind)>հիշեցնել</label><button class="g">Պահպանել</button></form>
</div>
@empty<p>Բազան դատարկ է։ Սեղմիր «Ներմուծել Excel-ից»։</p>@endforelse
{{ $contacts->links() }}
@if($imported > 0)
<div class="box" style="margin-top:24px;border-color:#f3b8b3"><b>Ջնջել ամբողջ ներմուծված բազան ({{ $imported }} հաճախորդ)</b>
  <p style="color:var(--mute);margin:6px 0">Օգտակար է, երբ ուզում ես Excel-ը նորից ներմուծել սկզբից։ Ձեռքով գրած նշումները այդ հաճախորդների համար նույնպես կջնջվեն։ Կայքի հաճախորդների պատվերները, հաշիվները և նրանց հիշեցումների նշումները չեն ջնջվում։</p>
  <form method="POST" action="{{ url('/admin/crm/delete-imported') }}" class="row" onsubmit="return confirm('Վստա՞հ ես։ Սա չի կարելի հետ բերել։')">@csrf
    <input name="confirm" placeholder="Գրիր՝ ՋՆՋԵԼ" required style="width:170px"><button class="d">Ջնջել ամբողջը</button></form></div>
@endif
@endsection
