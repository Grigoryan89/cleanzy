@extends('layouts.site')
@push('styles')
<style>
[hidden]{display:none!important}
.order{max-width:1000px}.cols{display:grid;grid-template-columns:1fr 290px;gap:32px;align-items:start}
fieldset{border:0;padding:0;margin:0 0 20px}legend,label.t{font-size:13px;color:var(--mute);margin-bottom:6px;display:block}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.opt{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:11px 14px;border:1px solid var(--line);border-radius:12px;background:#fff;cursor:pointer;font-size:14px;position:relative}
.opt input[type=radio],.opt input[type=checkbox]{position:absolute;opacity:0}.opt:has(input:checked){background:var(--tint);border-color:var(--brand)}.opt:has(input:focus-visible){outline:2px solid var(--brand)}
.opt input[type=number]{width:70px}
.chip{padding:6px 14px;border:1px solid var(--line);border-radius:99px;background:#fff;cursor:pointer;font-size:13px;position:relative}
.chip input{position:absolute;opacity:0}.chip:has(input:checked){background:var(--brand);color:#fff;border-color:var(--brand)}.chip:has(input:focus-visible){outline:2px solid var(--brand)}
.chip.off{opacity:.4;text-decoration:line-through;pointer-events:none}.row{display:flex;gap:8px;flex-wrap:wrap}
.order input[type=text],.order input[type=number],.order input[type=date],.order input[type=tel],.order textarea,.order input[type=file]{width:100%;padding:9px 10px;border:1px solid var(--line);border-radius:10px;font:inherit;background:#fff;color:var(--ink)}
.order textarea{height:80px}.err{color:#b3261e;font-size:13px;margin-top:4px}.hint{color:var(--mute);font-size:12px;margin-top:4px}.hp{position:absolute;left:-9999px}
aside{position:sticky;top:16px;background:var(--ink);color:#fff;border-radius:20px;padding:20px}aside small{color:#b7b9e6;font-size:12px}
aside .sum{font:700 28px 'Noto Serif Armenian',serif;margin:6px 0}.btn{border:0;cursor:pointer;font:inherit;font-weight:700}aside .btn{width:100%;margin-top:12px}
@media(max-width:800px){.cols{grid-template-columns:1fr}aside{position:static;order:-1}.grid{grid-template-columns:1fr}}
</style>
@endpush
@section('content')
@php
  $t = fn ($k) => config("order_ui.$k.$loc");
  $sk = ['seasonal' => 'seasonal', 'renovation' => 'renovation', 'dry' => 'dry-cleaning'];
  $e = fn ($k) => $errors->first($k);
  $P = \App\Services\Pricing::all();
@endphp
<main class="wrap order">
  <h1>{{ $t('title') }}</h1>
  @if($errors->any())<div class="box err" role="alert">{{ $t('check') }}@if($errors->has('time')) {{ $t('taken') }}@endif</div>@endif
  <div class="cols">
  <form id="f" method="POST" action="{{ url('/order') }}" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="lang" value="{{ $loc }}">
    <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

    <fieldset><legend>{{ $t('service') }}</legend><div class="grid">
      @foreach($sk as $k => $slug)<label class="opt"><span>{{ $c['services'][$slug]['name'][$loc] }}<small class="hint" style="display:block">{{ \App\Services\Pricing::fill($c['services'][$slug]['from'][$loc], $loc) }}</small></span><input type="radio" name="service" value="{{ $k }}" @checked(old('service', 'seasonal') == $k)></label>@endforeach
    </div></fieldset>

    <fieldset data-s="seasonal"><div class="grid">
      <label class="opt"><span>{{ $t('whole') }}</span><input type="radio" name="mode" value="full" @checked(old('mode', 'full') == 'full')></label>
      <label class="opt"><span>{{ $t('partial') }}</span><input type="radio" name="mode" value="partial" @checked(old('mode') == 'partial')></label>
    </div></fieldset>

    <div data-s="seasonal renovation" data-m="full">
      <fieldset><label class="t" for="area">{{ $t('area') }}</label><input id="area" type="number" name="area" min="10" max="5000" value="{{ old('area', 60) }}" style="width:140px"><div class="err">{{ $e('area') }}</div></fieldset>
      <fieldset><legend>{{ $t('workers') }}</legend><div class="row">
        @foreach([1, 2] as $w)<label class="chip"><input type="radio" name="workers" value="{{ $w }}" @checked(old('workers', 1) == $w)>{{ $w }}</label>@endforeach</div></fieldset>
    </div>
    <fieldset data-s="seasonal" data-m="full"><legend>{{ $t('extras') }}</legend><div class="grid">
        @foreach(['fridge', 'oven', 'balcony'] as $x)<label class="opt"><span>{{ $t($x) }}</span><span>+{{ number_format($P["extra_$x"], 0, '', ' ') }} Դ</span><input type="checkbox" name="extras[]" value="{{ $x }}" @checked(in_array($x, old('extras', [])))></label>@endforeach
      </div></fieldset>

    <fieldset data-s="seasonal" data-m="partial"><div class="grid">
      <label class="opt"><span>{{ $t('windows') }}</span><input type="number" name="parts[windows]" min="0" max="100" value="{{ old('parts.windows', 0) }}"></label>
      <label class="opt"><span>{{ $t('bathrooms') }}</span><input type="number" name="parts[bathrooms]" min="0" max="20" value="{{ old('parts.bathrooms', 0) }}"></label>
    </div><div class="err">{{ $e('parts') }}</div></fieldset>

    <fieldset data-s="dry"><legend>{{ $t('items') }}</legend><div class="grid">
      @foreach(['sofa', 'sofa_pillows', 'mattress'] as $x)<label class="opt"><span>{{ $t($x) }}<br><small class="hint">{{ number_format($P["dry_$x"], 0, '', ' ') }} Դ</small></span><input type="number" name="items[{{ $x }}]" min="0" max="20" value="{{ old("items.$x", 0) }}"></label>@endforeach
    </div>
      <label class="t" for="od" style="margin-top:10px">{{ $t('other') }}</label><input id="od" type="text" name="other_desc" value="{{ old('other_desc') }}" maxlength="500">
      <div class="err">{{ $e('items') }}</div></fieldset>

    <fieldset><label class="t" for="media">{{ $t('photos') }}</label><input id="media" type="file" name="media[]" multiple accept="image/*,video/mp4,video/quicktime"><div class="hint">{{ $t('photos_hint') }}</div><div class="err">{{ $e('media') }}{{ $e('media.0') }}</div></fieldset>

    <div class="grid" style="margin-bottom:20px">
      <div><label class="t" for="date">{{ $t('date') }}</label><input id="date" type="date" name="date" min="{{ now()->toDateString() }}" value="{{ old('date') }}" required><div class="err">{{ $e('date') }}</div></div>
      <div><span class="t" style="font-size:13px;color:var(--mute);display:block;margin-bottom:6px">{{ $t('time') }}</span><div class="row" id="slots">
        @foreach(config('cleanzy.slots') as $s)<label class="chip"><input type="radio" name="time" value="{{ $s }}" required @checked(old('time') == $s)>{{ $s }}</label>@endforeach</div>@error('time')<div class="err">{{ $t('required') }}</div>@enderror</div>
    </div>

    <div class="grid" style="margin-bottom:14px">
      <div><label class="t" for="name">{{ $t('name') }}</label><input id="name" type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" autocomplete="name" required>@error('name')<div class="err">{{ $t('required') }}</div>@enderror</div>
      <div><label class="t" for="phone">{{ $t('phone') }}</label><input id="phone" type="tel" inputmode="tel" pattern="[+0-9 ()\-]{9,22}" name="phone" value="{{ old('phone', auth()->check() ? '+' . auth()->user()->phone : '+374') }}" autocomplete="tel" required><div class="hint">{{ $t('phone_hint') }}</div>@if($errors->has('phone'))<div class="err">{{ $t('bad_phone') }}</div>@endif</div>
    </div>
    <label class="t" for="address">{{ $t('address') }}</label><input id="address" type="text" name="address" value="{{ old('address') }}" autocomplete="street-address" required>@error('address')<div class="err">{{ $t('required') }}</div>@enderror<div style="margin-bottom:14px"></div>
    <label class="t" for="notes">{{ $t('notes') }}</label><textarea id="notes" name="notes">{{ old('notes') }}</textarea>
  </form>

  <aside aria-live="polite">
    <small>{{ $t('est') }}</small><div class="sum" id="sum">0 Դ</div><small>{{ $t('final_note') }}</small>
    <button class="btn" form="f" type="submit">{{ $t('submit') }}</button>
  </aside>
  </div>
</main>
<script>
const P = @json($P), FROM = @json($t('from'));
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
const val = n => ($(`[name="${n}"]:checked`) || {}).value;
const fmt = n => n.toLocaleString('fr-FR').replace(/[\u202f\u00a0]/g, ' ');
function update() {
  const s = val('service'), m = s === 'seasonal' ? val('mode') : 'full';
  $$('[data-s]').forEach(b => {
    const on = b.dataset.s.split(' ').includes(s) && (!b.dataset.m || b.dataset.m === m);
    b.hidden = !on; b.querySelectorAll('input,select,textarea').forEach(i => i.disabled = !on);
  });
  let t = 0, from = false;
  if (s === 'dry') { from = true; ['sofa', 'sofa_pillows', 'mattress'].forEach(k => t += (+$(`[name="items[${k}]"]`).value || 0) * P['dry_' + k]); }
  else if (s === 'seasonal' && m === 'partial') { t = P.partial_min; from = true; }
  else {
    const w = val('workers') === '2' ? 2 : 1;
    t = Math.max((+$('#area').value || 0) * P[s + '_rate'], P[s + '_min' + w]);
    if (s === 'seasonal') $$('[name="extras[]"]:checked').forEach(c => t += P['extra_' + c.value]);
  }
  $('#sum').textContent = (from ? FROM + ' ' : '') + fmt(t) + ' Դ';
}
async function slots() {
  const d = $('#date').value; if (!d) return;
  const taken = await (await fetch('{{ url('/slots') }}?date=' + d)).json();
  $$('#slots .chip').forEach(c => { const i = c.querySelector('input'), off = taken.includes(i.value); c.classList.toggle('off', off); if (off) i.checked = false; });
}
$('#f').addEventListener('input', update); $('#date').addEventListener('change', slots);
update(); slots();
</script>
@endsection
