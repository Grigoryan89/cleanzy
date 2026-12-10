@extends('admin.layout')
@section('c')
<h1>Նոր պատվեր ձեռքով</h1>
<p style="color:var(--mute)">Զանգով, Facebook-ով, Instagram-ով կամ WhatsApp-ով եկած պատվերը գրանցիր այստեղ։ Այն երևում է նույն ցանկում, աղյուսակում և հիշեցումներում։ Հաճախորդին հաշիվ բացել պետք չէ։</p>
@if($errors->any())<p style="color:#b3261e">Ստուգիր դաշտերը (հեռախոսը պետք է լինի հայկական համար, օրը և ժամը՝ լրացված)։</p>@endif
<form method="POST" action="{{ url('/admin/new-order') }}" class="box">@csrf
  <div class="row" style="margin-bottom:10px">
    <select name="source" required><option value="phone">Զանգ</option><option value="facebook">Facebook</option><option value="instagram">Instagram</option><option value="whatsapp">WhatsApp</option><option value="other">Այլ</option></select>
    <select name="service" required>@foreach(\App\Models\Order::SERVICES as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select>
    <input type="number" name="area" placeholder="Մակերես մ²" min="0" max="5000" style="width:120px"><input type="number" name="workers_n" placeholder="Աշխատակիցներ" min="1" max="10" style="width:130px">
  </div>
  <div class="row" style="margin-bottom:10px"><input name="name" placeholder="Հաճախորդի անուն" required maxlength="100" value="{{ old('name') }}"><input name="phone" placeholder="+374 77 123456" required value="{{ old('phone') }}"><input name="address" placeholder="Հասցե" maxlength="255" style="flex:1;min-width:220px" value="{{ old('address') }}"></div>
  <div class="row" style="margin-bottom:10px"><input type="date" name="date" required value="{{ old('date') }}"><input type="time" name="time" required value="{{ old('time', '10:00') }}"><input type="number" name="price" placeholder="Գին (Դ)" min="0" style="width:130px" value="{{ old('price') }}">
    <select name="status"><option value="price_confirmed">Գինը հաստատված</option><option value="new">Նոր</option><option value="done">Կատարված</option></select></div>
  <div style="margin-bottom:10px">@foreach($workers as $w)<label class="w"><input type="checkbox" name="workers[]" value="{{ $w->id }}">{{ $w->name }}</label>@endforeach</div>
  <textarea name="notes" placeholder="Նշումներ" maxlength="1000" style="width:100%;height:70px;margin-bottom:10px">{{ old('notes') }}</textarea>
  <button>Պահպանել</button>
</form>
@endsection
