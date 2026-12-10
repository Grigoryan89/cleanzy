@extends('admin.layout')
@section('c')
<h1>Ներմուծում Excel-ից</h1>
@if($step === 1)
<div class="box"><ol style="line-height:1.8"><li>Excel-ում՝ <b>File → Save As → CSV UTF-8 (Comma delimited) (*.csv)</b> (Google Sheets-ում՝ File → Download → .csv)։ Կարևոր է «UTF-8», այլապես հայերեն տառերը կփչանան։</li>
  <li>Առաջին տողը պետք է լինի սյուների վերնագրերը (ինչպես քո աղյուսակում)։ Նույն հեռախոսով տողերը միավորվում են մեկ հաճախորդի մեջ։ Նորից ներմուծելը չի կրկնօրինակում հաճախորդներին, այլ թարմացնում է նրանց։</li>
  <li>Ընտրիր ֆայլը ստորև։ Հաջորդ քայլում կընտրես, թե որ սյունն ինչ է։</li></ol>
  @if($errors->has('file'))<p style="color:#b3261e">Ֆայլը չկարդացվեց։ Ստուգիր, որ պահպանել ես <b>CSV UTF-8</b> տարբերակով, և որ կան վերնագիր և առնվազն մեկ տող։</p>@endif
  <form method="POST" action="{{ url('/admin/crm-import') }}" enctype="multipart/form-data" class="row">@csrf<input type="file" name="file" accept=".csv,text/csv,text/plain" required><button>Շարունակել</button></form></div>
@else
<p style="color:var(--mute)">Ընտրիր, թե որ սյունակն ինչ տվյալ է։ <b>Հեռախոսը պարտադիր է</b> (եթե մեկ վանդակում երկու համար է, վերցվում է առաջինը)։ Ամսաթվի տարին, եթե գրված չէ (օր.՝ «Նոյ 29»), ընդունվում է ընթացիկ տարին։ <b>Ստուգիր յուրաքանչյուր ընտրությունը</b>, հատկապես «Գին» դաշտը՝ այն պետք է լինի գումարի սյունը (ոչ թե հասցեն)։ Թվերը վերցվում են միայն այն վանդակներից, որոնք թվով են սկսվում։</p>
<form method="POST" action="{{ url('/admin/crm-import/run') }}" class="box">@csrf
  @foreach(['phone' => 'Հեռախոս (պարտադիր)', 'name' => 'Հաճախորդի անուն', 'address' => 'Հասցե', 'date' => 'Ամսաթիվ', 'service' => 'Ծառայության տեսակ', 'price' => 'Գին (գումար)', 'price2' => 'Քիմմաքրման գումար (գումարվում է գնին, ոչ պարտադիր)', 'notes' => 'Նշումներ'] as $f => $label)
  <div class="row" style="margin:6px 0"><label style="width:300px">{{ $label }}</label>
    <select name="{{ $f }}" @if($f === 'phone') required @endif><option value="">— չեմ ներմուծում —</option>@foreach($headers as $i => $h)<option value="{{ $i }}" @selected(($guess[$f] ?? '') === (string) $i)>{{ chr(65 + ($i % 26)) }}{{ $i >= 26 ? '+' : '' }} · {{ trim($h) !== '' ? $h : '(առանց վերնագրի)' }}</option>@endforeach</select></div>
  @endforeach
  <p><label><input type="checkbox" name="count_priced" value="1" checked> «Պատվեր» հաշվել միայն այն տողերը, որոնցում գին կա (նշումներ, չհաստատված կամ դատարկ տողերը չեն հաշվվի)</label></p>
  <h3>Առաջին տողերը</h3>
  <div class="scroll"><table class="xl"><tr>@foreach($headers as $h)<th>{{ $h }}</th>@endforeach</tr>@foreach($preview as $row)<tr>@foreach($headers as $i => $h)<td>{{ $row[$i] ?? '' }}</td>@endforeach</tr>@endforeach</table></div>
  <p><button>Ներմուծել</button> <a href="{{ url('/admin/crm-import') }}">Չեղարկել</a></p>
</form>
@endif
@endsection
