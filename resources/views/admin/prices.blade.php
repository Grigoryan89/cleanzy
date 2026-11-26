@extends('admin.layout')
@section('c')
@php $L = [
 'seasonal_rate' => 'Սեզոնային՝ գին 1 մ²', 'seasonal_min1' => 'Սեզոնային՝ նվազագույն, 1 աշխատակից', 'seasonal_min2' => 'Սեզոնային՝ նվազագույն, 2 աշխատակից',
 'renovation_rate' => 'Հետշինարարական՝ գին 1 մ²', 'renovation_min1' => 'Հետշինարարական՝ նվազագույն, 1 աշխատակից', 'renovation_min2' => 'Հետշինարարական՝ նվազագույն, 2 աշխատակից',
 'partial_min' => 'Մասնակի ընտրություն՝ նվազագույն (սկսած)', 'dry_sofa' => 'Բազմոց + 2 բազկաթոռ', 'dry_sofa_pillows' => 'Բազմոց + 2 բազկաթոռ + բարձեր', 'dry_mattress' => 'Ներքնակ (սկսած)',
 'extra_fridge' => 'Լրացուցիչ՝ սառնարանի ներսը', 'extra_oven' => 'Լրացուցիչ՝ ջեռոցի ներսը', 'extra_balcony' => 'Լրացուցիչ՝ պատշգամբ',
 'extra_hour' => 'Լրացուցիչ ժամ, մեկ աշխատակցի համար (միայն տեղեկատվության համար, վերջնական գինը դու ես դնում)', 'teams' => 'Թիմերի քանակ (քանի պատվեր կարող է սկսվել նույն ժամին)']; @endphp
<h1>Գներ</h1>
@if(session('saved'))<p class="ok">Պահպանված է։ Նոր գները կայքում գործում են անմիջապես։</p>@endif
@if($errors->any())<p style="color:#b3261e">Ստուգեք դաշտերը՝ միայն ամբողջ թվեր։</p>@endif
<form method="POST" action="{{ url('/admin/prices') }}" class="box">@csrf
  @foreach($L as $k => $label)<div class="row" style="justify-content:space-between;margin:6px 0"><label for="{{ $k }}">{{ $label }}</label><input id="{{ $k }}" type="number" name="{{ $k }}" min="0" value="{{ old($k, $P[$k]) }}"></div>@endforeach
  <button style="margin-top:10px">Պահպանել</button>
</form>
<p style="color:var(--mute)">Արդեն ուղարկված պատվերները պահում են իրենց մոտավոր գինը։</p>
@endsection
