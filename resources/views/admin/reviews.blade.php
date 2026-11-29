@extends('admin.layout')
@section('c')
<h1>Կարծիքներ</h1>
<p style="color:var(--mute)">Ավելացրու միայն իրական հաճախորդների կարծիքները։ Դրանք երևում են գլխավոր էջում։</p>
<form method="POST" action="{{ url('/admin/reviews') }}" class="box row">@csrf
  <input name="name" placeholder="Հաճախորդի անունը" required maxlength="100">
  <select name="stars">@foreach([5, 4, 3, 2, 1] as $s)<option value="{{ $s }}">{{ str_repeat('★', $s) }}</option>@endforeach</select>
  <input name="text" placeholder="Կարծիքի տեքստը" required maxlength="1000" style="flex:1;min-width:220px"><button>Ավելացնել</button>
</form>
@foreach($reviews as $r)
<div class="o row" style="justify-content:space-between"><span><b>{{ $r->name }}</b> <span style="color:#f0a800">{{ str_repeat('★', $r->stars) }}</span><br>{{ $r->text }}</span>
  <form method="POST" action="{{ url('/admin/reviews/' . $r->id . '/delete') }}" onsubmit="return confirm('Ջնջե՞լ')">@csrf<button class="d">Ջնջել</button></form></div>
@endforeach
@endsection
