@extends('admin.layout')
@section('c')
<h1>Այցելուներ (վերջին 30 օր)</h1>
<div class="box">
  <p><b>Իրական մարդիկ՝ {{ $people }}</b> (բրաուզերը կատարել է JavaScript, սա ամենավստահ նշանն է)</p>
  <div class="row" style="gap:24px"><span>🇦🇲 Հայաստանից՝ <b>{{ $am }}</b></span><span>🌍 Արտասահմանից՝ <b>{{ $abroad }}</b></span><span>❔ Երկիրը հայտնի չէ՝ <b>{{ $unknown }}</b></span></div>
</div>
<div class="box"><p style="margin-top:0"><b>Հավանաբար բոտեր՝ {{ $botHits }} այց</b> (նույնականացվում են իրենց անունով) <br><b>Չհաստատված՝ {{ $maybe }}</b> (բոտ չեն ներկայանում, բայց JavaScript չեն կատարել՝ հաճախ սկրիպտներ են կամ չբեռնված էջեր)</p>
  @foreach($bots as $b)<div class="row" style="justify-content:space-between"><code>{{ $b->bot_name }}</code><span>{{ $b->n }}</span></div>@endforeach</div>
<div class="box"><b>Երկրներ (բացի Հայաստանից)</b>@forelse($countries as $c)<div class="row" style="justify-content:space-between"><code>{{ $c->country }}</code><span>{{ $c->n }}</span></div>@empty<p style="color:var(--mute)">Դեռ տվյալ չկա։</p>@endforelse</div>
<p style="color:var(--mute);font-size:13px">Երկիրը որոշվում է այցելուի IP-ով՝ ipwho.is ծառայության միջոցով (IP-ն մենք չենք պահում, պահվում է միայն երկրի կոդը)։ Տեղական թեստի ժամանակ (127.0.0.1) երկիրը «հայտնի չէ» է։ Անջատելու համար `.env`-ում դիր `GEO_LOOKUP=false`։</p>
@endsection
