@extends('admin.layout')
@section('c')
<h1>Օրեր և ծանրաբեռնվածություն</h1>
<p style="color:var(--mute)">Սովորաբար նույն ժամին կարող է սկսվել <b>{{ $default }}</b> պատվեր (սա «Թիմերի քանակ»-ն է <a href="{{ url('/admin/prices') }}">Գներ</a> էջում)։ Այստեղ կարող ես որևէ օրվա համար փոխել այդ թիվը։ <b>0</b>՝ այդ օրը պատվերներ չենք ընդունում (հանգստյան օր, տոն)։ Նախկինում ընդունված պատվերները չեն ջնջվում։</p>
@if($errors->any())<p style="color:#b3261e">Ստուգեք՝ ամսաթիվը չպետք է լինի անցյալում, թիվը՝ 0–50։</p>@endif
<form method="POST" action="{{ url('/admin/days') }}" class="box row">@csrf
  <input type="date" name="date" min="{{ now()->toDateString() }}" required>
  <input type="number" name="capacity" min="0" max="50" placeholder="Քանի պատվեր նույն ժամին" required style="width:210px">
  <input name="note" placeholder="Նշում (օր.՝ տոն)" maxlength="100"><button>Պահպանել</button>
</form>
@forelse($rules as $r)
<div class="o row" style="justify-content:space-between"><span><b>{{ $r->date->format('d.m.Y') }}</b> · {{ $r->capacity == 0 ? 'պատվերներ չենք ընդունում' : $r->capacity . ' պատվեր նույն ժամին' }} @if($r->note)<code>{{ $r->note }}</code>@endif</span>
  <form method="POST" action="{{ url('/admin/days/' . $r->id . '/delete') }}">@csrf<button class="g">Վերադարձնել սովորականին</button></form></div>
@empty<p style="color:var(--mute)">Հատուկ օրեր չկան։</p>@endforelse
@endsection
