@extends('admin.layout')
@section('c')
<h1>Կայքի նկարները</h1>
<p style="color:var(--mute)">Ընտրիր նկարը և սեղմիր «Փոխել»։ Նոր նկարը անմիջապես հայտնվում է կայքում։ «Վերադարձնել»-ը վերականգնում է սկզբնականը։ Խորհուրդ՝ լայնությունը առնվազն 1200 px։</p>
@if(session('ok'))<p class="ok">Պահպանված է։</p>@endif
@if($errors->any())<p style="color:#b3261e">Սխալ՝ նկարը պետք է լինի jpg, png կամ webp, մինչև 6 ՄԲ։</p>@endif
@foreach($rows as $r)
<div class="o row" style="justify-content:space-between">
  <div class="row">@if($r['url'])<img class="thumb" src="{{ $r['url'] }}" alt="">@else<span class="thumb"></span>@endif<b>{{ $r['label'] }}</b></div>
  <div class="row">
    <form method="POST" action="{{ url('/admin/images') }}" enctype="multipart/form-data" class="row">@csrf<input type="hidden" name="key" value="{{ $r['key'] }}"><input type="file" name="image" accept="image/*" required><button>Փոխել</button></form>
    @if($r['custom'])<form method="POST" action="{{ url('/admin/images/' . $r['key'] . '/reset') }}">@csrf<button class="g">Վերադարձնել</button></form>@endif
  </div>
</div>
@endforeach
@endsection
