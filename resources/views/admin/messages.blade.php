@extends('admin.layout')
@section('c')
<h1>Հաղորդագրություններ</h1>
@forelse($messages as $m)
<div class="o"><b>{{ $m->name }}</b> · <a href="tel:{{ $m->phone }}">{{ $m->phone }}</a>@if($m->email) · {{ $m->email }}@endif · <code>{{ $m->created_at->format('d.m.Y H:i') }}</code>
  <p style="margin:8px 0 0;white-space:pre-line">{{ $m->message }}</p></div>
@empty<p>Հաղորդագրություններ չկան։</p>@endforelse
@endsection
