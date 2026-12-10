@extends('admin.layout')
@section('c')
<h1>Պատվերների աղյուսակ</h1>
<form method="GET" class="row" style="margin-bottom:12px"><input type="month" name="month" value="{{ $month }}"><button>Ցույց տալ</button>
  <a class="b" href="{{ url('/admin/export.csv?month=' . $month) }}" style="margin-left:auto">⬇ Ներբեռնել Excel-ի համար (CSV)</a></form>
<div class="scroll"><table class="xl"><tr><th>#</th>@foreach($head as $h)<th>{{ $h }}</th>@endforeach</tr>
@forelse($rows as [$id, $r])<tr><td><a href="{{ url('/admin?date=' . \Illuminate\Support\Carbon::createFromFormat('d.m.Y', $r[0])->format('Y-m-d')) }}">{{ $id }}</a></td>@foreach($r as $cell)<td>{{ $cell }}</td>@endforeach</tr>
@empty<tr><td colspan="{{ count($head) + 1 }}">Այս ամսվա համար պատվեր չկա։</td></tr>@endforelse</table></div>
<p style="color:var(--mute);font-size:13px">CSV ֆայլը բացվում է Excel-ում և Google Sheets-ում (անունները հայերեն են, կոդավորումը՝ UTF-8)։</p>
@endsection
