@extends('admin.layout')
@section('c')
<h1>Աշխատողներ</h1>
<form method="POST" action="{{ url('/admin/workers') }}" class="box row">@csrf
  <input name="name" placeholder="Անուն" required><input name="phone" placeholder="Հեռախոս (ոչ պարտադիր)"><button>Ավելացնել</button>
</form>
@foreach($workers as $w)
<div class="o row" style="justify-content:space-between;{{ $w->active ? '' : 'opacity:.55' }}">
  <span><b>{{ $w->name }}</b> {{ $w->phone }}</span>
  <form method="POST" action="{{ url('/admin/workers/' . $w->id . '/toggle') }}">@csrf<button class="g">{{ $w->active ? 'Անջատել' : 'Միացնել' }}</button></form>
</div>
@endforeach
<p style="color:var(--mute)">Անջատված աշխատողը այլևս չի առաջարկվում նոր պատվերներին, բայց մնում է հին պատվերների վրա։</p>
@endsection
