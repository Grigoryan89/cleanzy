@extends('admin.layout')
@section('c')
<h1>Հիշեցումներ</h1>
<p style="color:var(--mute)">Հաճախորդներ, որոնց վերջին մաքրումից անցել է առնվազն <b>{{ $days }}</b> օր։ Հաճախորդները, որոնք հրաժարվել են հիշեցումներից, այստեղ չեն երևում։</p>
@if(session('email_result'))@php $er = session('email_result'); @endphp<div class="box"><b class="ok">Էլ. փոստով ուղարկվեց՝ {{ $er['sent'] }}</b>@if($er['failed']) · <b style="color:#b3261e">չհաջողվեց՝ {{ $er['failed'] }}</b> (ստուգիր «Ծանուցման թեստ»-ը)@endif</div>@endif
<div class="box"><b>Էլ. փոստով (ավտոմատ)</b>
  <p style="margin:6px 0;color:var(--mute)">Այս ցանկից <b>{{ $emailCount }}</b> հաճախորդ իր հաշվում էլ. փոստ է գրել և համաձայն է հիշեցումների։ Նրանց նամակը կարող է գնալ ինքնաբերաբար՝ օրը մեկ անգամ։</p>
  <form method="POST" action="{{ url('/admin/reminders/email-now') }}" onsubmit="return confirm('Ուղարկե՞լ էլ. փոստով հիմա։')">@csrf<button @if(!$emailCount) disabled style="opacity:.5" @endif>Ուղարկել էլ. փոստով հիմա</button></form>
  <p style="font-size:13px;color:var(--mute);margin:8px 0 0">Ամեն օր ինքնաբերաբար ուղարկելու համար cPanel → Cron Jobs-ում ավելացրու օրական մեկ անգամ աշխատող առաջադրանք՝
  <code>curl -s "{{ url('/cron/remind/' . ($cronKey ?: 'CRON_KEY-ը-դիր-.env-ում')) }}" &gt; /dev/null</code>
  @if(!$cronKey)<br><b style="color:#b3261e">Նախ .env-ում դիր CRON_KEY=ինչ-որ-երկար-գաղտնի-բառ</b>@endif</p></div>
<div class="box"><b>WhatsApp-ով (քո սեղմումով)</b> · ցանկում՝ {{ count($list) }}
  <form method="GET" class="row" style="margin-top:6px">Օրեր՝ <input type="number" name="days" value="{{ $days }}" min="7" max="365" style="width:90px"><button class="g">Թարմացնել</button></form>
  <p style="color:var(--mute);margin:6px 0 0">«WhatsApp»-ը բացում է պատրաստի հաղորդագրությամբ զրույց, դու սեղմում ես «Ուղարկել», հետո «✓ Ուղարկեցի»՝ նրան 50 օր չենք առաջարկի։</p></div>
@forelse($list as $v)
<div class="o"><div class="row" style="justify-content:space-between"><span><b>{{ $v['name'] ?: '—' }}</b> · +{{ $v['phone'] }} <span class="tag">վերջին՝ {{ $v['last']->format('d.m.Y') }}</span></span></div>
  <div style="color:var(--mute);font-size:13px;margin:4px 0">{{ $v['service'] }}</div>
  <div class="row"><a class="b" href="https://wa.me/{{ $v['phone'] }}?text={{ rawurlencode($v['text']) }}" target="_blank" rel="noopener">WhatsApp</a>
    <form method="POST" action="{{ url('/admin/reminders/mark') }}">@csrf<input type="hidden" name="phone" value="{{ $v['phone'] }}"><input type="hidden" name="name" value="{{ $v['name'] }}"><button class="g">✓ Ուղարկեցի</button></form>
    <form method="POST" action="{{ url('/admin/reminders/mark') }}" onsubmit="return confirm('Այլևս չհիշեցնե՞լ այս հաճախորդին։')">@csrf<input type="hidden" name="phone" value="{{ $v['phone'] }}"><input type="hidden" name="name" value="{{ $v['name'] }}"><input type="hidden" name="optout" value="1"><button class="g">Այլևս մի հիշեցրու</button></form></div></div>
@empty<p>Հիշեցնելու հաճախորդ չկա։ Ներմուծիր Excel-ի բազան՝ <a href="{{ url('/admin/crm-import') }}">CRM → ներմուծում</a>։</p>@endforelse
@endsection
