@extends('admin.layout')
@section('c')
@php $waiting = \App\Models\Order::where('status', 'new')->count(); @endphp
<h1>Պատվերներ</h1>
@if($waiting)<div class="alert">⚠ Գնի հաստատման սպասող պատվերներ՝ <b>{{ $waiting }}</b> · <a href="{{ url('/admin?status=new') }}">ցույց տալ միայն դրանք</a></div>@endif
<form method="GET" class="row" style="margin-bottom:14px">
  <input type="date" name="date" value="{{ request('date') }}">
  <select name="worker"><option value="">Բոլոր աշխատողները</option>@foreach($workers as $w)<option value="{{ $w->id }}" @selected(request('worker') == $w->id)>{{ $w->name }}</option>@endforeach</select>
  <select name="status"><option value="">Բոլոր կարգավիճակները</option>@foreach(['new' => 'Սպասում է գնի հաստատմանը', 'price_confirmed' => 'Գինը հաստատված', 'done' => 'Կատարված', 'cancelled' => 'Չեղարկված'] as $k => $v)<option value="{{ $k }}" @selected(request('status') == $k)>{{ $v }}</option>@endforeach</select>
  <button>Ֆիլտրել</button> <a href="{{ url('/admin') }}">Մաքրել</a> <a class="b" href="{{ url('/admin/new-order') }}" style="margin-left:auto">+ Պատվեր (զանգ, Facebook, Instagram)</a>
</form>
@forelse($orders as $o)
@php $digits = preg_replace('/\D/', '', $o->phone); $mine = $o->workers ?? []; $rt = \App\Models\OrderRating::where('order_id', $o->id)->first(); @endphp
<div class="o s-{{ $o->status }}">
  <b>#{{ $o->id }} · {{ $o->date->format('d.m.Y') }} {{ $o->time }}</b>
  @if($o->status === 'new')<span class="tag wait">Սպասում է գնի հաստատմանը</span>@endif
  <span class="tag">{{ \App\Models\Order::SOURCES[$o->source] ?? $o->source }}</span>
  @if($o->status === 'cancelled')<span class="tag r">չեղարկված՝ {{ $o->cancelled_by === 'customer' ? 'հաճախորդի կողմից' : 'ադմինի կողմից' }}</span>@endif
  @if($o->user_id)<a class="tag" href="{{ url('/admin/customers/' . $o->user_id) }}">հաշիվ</a>@endif
  @if($rt)<span class="tag">★ {{ $rt->service_stars }}/5</span>@endif<br>
  {{ $o->summary() }}<br>
  {{ $o->name }} · <a href="tel:{{ $o->phone }}">{{ $o->phone }}</a> · {{ $o->address }}<br>
  @if($o->notes)<i>{{ $o->notes }}</i><br>@endif
  @foreach($o->media ?? [] as $m)<a class="tag" href="{{ asset('storage/' . $m) }}" target="_blank" rel="noopener">Ֆայլ {{ $loop->iteration }}</a> @endforeach
  <div>Մոտավոր՝ @if($o->estimate > 0){{ $o->estimate_from ? 'սկսած ' : '' }}{{ number_format($o->estimate, 0, '', ' ') }} Դ @else<i>գինը չհաշվվեց՝ ճշտիր նկարով կամ զանգով</i>@endif</div>
  <form method="POST" action="{{ url('/admin/o/' . $o->id) }}" style="margin:8px 0">@csrf
    <div class="row">
      <input type="number" name="final_price" value="{{ $o->final_price }}" placeholder="Վերջնական գին" min="0">
      <select name="status">@foreach(['new' => 'Նոր', 'price_confirmed' => 'Գինը հաստատված', 'done' => 'Կատարված', 'cancelled' => 'Չեղարկված'] as $k => $v)<option value="{{ $k }}" @selected($o->status == $k)>{{ $v }}</option>@endforeach</select>
      <input type="date" name="date" value="{{ $o->date->format('Y-m-d') }}" title="Օր"><input type="time" name="time" value="{{ $o->time }}" title="Ժամ">
    </div>
    <div style="margin:8px 0">@foreach($workers->where('active', true)->merge($workers->whereIn('id', $mine))->unique('id') as $w)<label class="w"><input type="checkbox" name="workers[]" value="{{ $w->id }}" @checked(in_array($w->id, $mine))>{{ $w->name }}</label>@endforeach</div>
    <button>Պահպանել</button>
  </form>
  <div class="row">
    <a class="b" href="tel:{{ $o->phone }}">Զանգել</a>
    <a class="b" href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener">WhatsApp</a>
    <button type="button" class="g copy" data-text="{{ $o->workerText() }}">Պատճենել աշխատողի համար</button>
    <button type="button" class="g copy" data-text="{{ url('/status/' . $o->token) }}">Հաճախորդի հղում</button>
    <form method="POST" action="{{ url('/admin/o/' . $o->id . '/delete') }}" onsubmit="return confirm('Ջնջե՞լ պատվեր #{{ $o->id }}-ը ընդմիշտ։ Սա չի կարելի հետ բերել։')" style="margin-left:auto">@csrf<button class="d">Ջնջել</button></form>
  </div>
</div>
@empty<p>Պատվերներ չկան։</p>@endforelse
{{ $orders->links() }}
<script>
document.querySelectorAll('.copy').forEach(b => b.onclick = async () => {
  try { await navigator.clipboard.writeText(b.dataset.text); const t = b.textContent; b.textContent = '✓ Պատճենված է'; setTimeout(() => b.textContent = t, 1400); }
  catch (e) { prompt('Պատճենեք՝', b.dataset.text); }
});
</script>
@endsection
