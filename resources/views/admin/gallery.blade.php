@extends('admin.layout')
@section('c')
<h1>Գալերիա (մեր աշխատանքները)</h1>
@if(session('ok'))<p class="ok">Ավելացված է։</p>@endif
@if($errors->any())<p style="color:#b3261e">Սխալ՝ ֆայլը պետք է լինի jpg/png/webp նկար կամ mp4/mov տեսանյութ, մինչև 50 ՄԲ։</p>@endif
<form method="POST" action="{{ url('/admin/gallery') }}" enctype="multipart/form-data" class="box row">@csrf
  <select name="page" required>@foreach($pages as $k => $label)<option value="{{ $k }}">{{ $label }}</option>@endforeach</select>
  <input type="file" name="file" accept="image/*,video/mp4,video/quicktime" required>
  <input name="caption" placeholder="Ստորագրություն (ոչ պարտադիր)" maxlength="120">
  <input type="number" name="sort" placeholder="Հերթ" min="0" max="999" style="width:80px">
  <button>Ավելացնել</button>
</form>
@foreach($items->groupBy('page') as $page => $list)
<h3>{{ $pages[$page] ?? $page }}</h3>
@foreach($list as $g)
<div class="o row" style="justify-content:space-between">
  <div class="row">@if($g->type === 'video')<video class="thumb" src="{{ asset('storage/' . $g->path) }}#t=0.1" muted></video>@else<img class="thumb" src="{{ asset('storage/' . $g->path) }}" alt="">@endif<span>{{ $g->caption }} <code>{{ $g->type }} · հերթ {{ $g->sort }}</code></span></div>
  <form method="POST" action="{{ url('/admin/gallery/' . $g->id . '/delete') }}" onsubmit="return confirm('Ջնջե՞լ')">@csrf<button class="d">Ջնջել</button></form>
</div>
@endforeach
@endforeach
@endsection
