@extends('admin.layout')
@section('c')
<h1>Թիմ</h1>
<p style="color:var(--mute)">Այստեղ ավելացրու աշխատողներին՝ նկարով։ Երբ «Կայքում» նշված է, նրանք երևում են «Մեր մասին» էջում (հեռախոսը երբեք չի երևում)։ Նույն աշխատողներին կարող ես նշանակել պատվերներին։</p>
<form method="POST" action="{{ url('/admin/team') }}" enctype="multipart/form-data" class="box row">@csrf
  <input name="name" placeholder="Անուն" required maxlength="100"><input name="role" placeholder="Պաշտոն (օր.՝ մաքրման մասնագետ)" maxlength="100"><input name="phone" placeholder="Հեռախոս (ոչ պարտադիր)" maxlength="32">
  <input type="file" name="photo" accept="image/*"><label class="w"><input type="checkbox" name="show_public" value="1"> Կայքում</label><button>Ավելացնել</button>
</form>
@if($errors->any())<p style="color:#b3261e">Սխալ՝ նկարը պետք է լինի jpg, png կամ webp, մինչև 4 ՄԲ։</p>@endif
@foreach($workers as $w)
<div class="o row" style="justify-content:space-between;{{ $w->active ? '' : 'opacity:.55' }}">
  <div class="row">@if($w->photo)<img class="ava" src="{{ asset('storage/' . $w->photo) }}" alt="">@else<span class="ava"></span>@endif<span><b>{{ $w->name }}</b> {{ $w->role }}<br><code>{{ $w->phone }}</code></span></div>
  <div class="row">
    <form method="POST" action="{{ url('/admin/team/' . $w->id . '/photo') }}" enctype="multipart/form-data" class="row">@csrf<input type="file" name="photo" accept="image/*" required style="max-width:170px"><button class="g">Նկար</button></form>
    <form method="POST" action="{{ url('/admin/team/' . $w->id . '/public') }}">@csrf<button class="g">{{ $w->show_public ? '✓ Կայքում' : 'Թաքնված է' }}</button></form>
    <form method="POST" action="{{ url('/admin/workers/' . $w->id . '/toggle') }}">@csrf<button class="g">{{ $w->active ? 'Անջատել' : 'Միացնել' }}</button></form>
  </div>
</div>
@endforeach
@endsection
