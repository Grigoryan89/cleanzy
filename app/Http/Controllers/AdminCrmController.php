<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Order;
use App\Models\User;
use App\Models\Worker;
use App\Rules\ArmenianPhone;
use App\Support\Crm;
use App\Support\Phone;
use App\Support\Reminders;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminCrmController extends Controller {
  // ---- orders by phone / Facebook / Instagram
  public function newOrder() { return view('admin.order_new', ['workers' => Worker::where('active', true)->orderBy('name')->get()]); }

  public function storeOrder(Request $r) {
    $d = $r->validate([
      'source' => 'required|in:phone,facebook,instagram,whatsapp,other', 'name' => 'required|string|max:100', 'phone' => ['required', new ArmenianPhone],
      'address' => 'nullable|string|max:255', 'service' => 'required|in:' . implode(',', array_keys(Order::SERVICES)),
      'area' => 'nullable|integer|min:0|max:5000', 'workers_n' => 'nullable|integer|min:1|max:10', 'date' => 'required|date', 'time' => 'required|date_format:H:i',
      'price' => 'nullable|integer|min:0|max:10000000', 'status' => 'required|in:new,price_confirmed,done', 'notes' => 'nullable|string|max:1000',
      'workers' => 'array', 'workers.*' => 'integer|exists:workers,id',
    ]);
    $details = ['mode' => 'full'] + (!empty($d['area']) ? ['area' => (int) $d['area']] : []) + ['workers' => (int) ($d['workers_n'] ?? 1)];
    Order::create([
      'token' => Str::random(32), 'user_id' => null, 'service' => $d['service'], 'details' => $details, 'media' => [], 'date' => $d['date'], 'time' => $d['time'],
      'name' => $d['name'], 'phone' => Phone::format(Phone::norm($d['phone'])), 'address' => $d['address'] ?? '', 'notes' => $d['notes'] ?? null,
      'estimate' => (int) ($d['price'] ?? 0), 'estimate_from' => false, 'final_price' => $d['price'] ?? null, 'status' => $d['status'],
      'workers' => array_map('intval', $d['workers'] ?? []), 'lang' => 'hy', 'source' => $d['source'],
    ]);
    return redirect('/admin');
  }

  // ---- table like the Excel sheet + export to Excel
  private function month(Request $r): string { return preg_match('/^\d{4}-\d{2}$/', (string) $r->query('month')) ? $r->query('month') : now()->format('Y-m'); }
  private function monthOrders(string $month) {
    $from = Carbon::parse($month . '-01');
    return Order::whereBetween('date', [$from->toDateString(), $from->copy()->endOfMonth()->toDateString()])->orderBy('date')->orderBy('time')->get();
  }
  private function row(Order $o, $workers): array {
    return [$o->date->format('d.m.Y'), $o->time, $o->name, $o->phone, $o->summary(), $o->details['area'] ?? '', $o->final_price ?? ($o->estimate ?: ''),
      collect($o->workers ?? [])->map(fn ($id) => $workers[$id]->name ?? '')->filter()->implode(', '), $o->address, Order::SOURCES[$o->source] ?? $o->source,
      ['new' => 'նոր', 'price_confirmed' => 'գինը հաստատված', 'done' => 'կատարված', 'cancelled' => 'չեղարկված'][$o->status] ?? $o->status, $o->notes];
  }
  private const HEAD = ['Ամսաթիվ', 'Ժամ', 'Պատվիրատու', 'Հեռ', 'Ծառայություն', 'Մակերես', 'Գին', 'Մասնագետ', 'Հասցե', 'Աղբյուր', 'Կարգավիճակ', 'Նշումներ'];

  public function table(Request $r) {
    $m = $this->month($r); $w = Worker::all()->keyBy('id');
    return view('admin.table', ['month' => $m, 'head' => self::HEAD, 'rows' => $this->monthOrders($m)->map(fn ($o) => [$o->id, $this->row($o, $w)])]);
  }

  public function export(Request $r) {
    $m = $this->month($r); $w = Worker::all()->keyBy('id'); $orders = $this->monthOrders($m);
    return response()->streamDownload(function () use ($orders, $w) {
      $out = fopen('php://output', 'w'); fwrite($out, "\xEF\xBB\xBF");
      fputcsv($out, self::HEAD, ';', '"', '\\');
      foreach ($orders as $o) fputcsv($out, $this->row($o, $w), ';', '"', '\\');
      fclose($out);
    }, "cleanzy-orders-$m.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
  }

  // ---- CRM contacts
  public function crm(Request $r) {
    $q = Contact::query()->orderByDesc('last_date');
    if ($s = trim((string) $r->query('q'))) $q->where(fn ($x) => $x->where('name', 'like', "%$s%")->orWhere('phone', 'like', '%' . preg_replace('/\D/', '', $s) . '%')->orWhere('address', 'like', "%$s%"));
    return view('admin.crm', ['contacts' => $q->paginate(50)->withQueryString(), 'total' => Contact::count(), 'imported' => Contact::where('source', 'excel')->count()]);
  }

  public function updateContact(Request $r, Contact $contact) {
    $d = $r->validate(['name' => 'nullable|string|max:100', 'address' => 'nullable|string|max:255', 'notes' => 'nullable|string|max:2000']);
    $contact->update($d + ['remind' => $r->boolean('remind')]);
    return back();
  }

  public function deleteContact(Contact $contact) { $contact->delete(); return back(); }

  /** Removes everything that came from an Excel import (contacts created by reminders for site customers stay). */
  public function deleteImported(Request $r) {
    $r->validate(['confirm' => 'required|in:ՋՆՋԵԼ']);
    $n = Contact::where('source', 'excel')->delete();
    return redirect('/admin/crm')->with('deleted', $n);
  }

  public function importForm() { return view('admin.crm_import', ['step' => 1]); }

  public function importUpload(Request $r) {
    $r->validate(['file' => 'required|file|max:10240']);
    $path = $r->file('file')->storeAs('crm', 'import.csv');
    $info = Crm::rows(Storage::path($path), 6);
    if (!$info['ok'] || count($info['rows']) < 2) return back()->withErrors(['file' => 'bad']);
    return view('admin.crm_import', ['step' => 2, 'headers' => $info['rows'][0], 'preview' => array_slice($info['rows'], 1), 'guess' => Crm::guess($info['rows'][0])]);
  }

  public function importRun(Request $r) {
    $map = $r->validate(['phone' => 'required|integer|min:0|max:200', 'name' => 'nullable|integer|min:0|max:200', 'address' => 'nullable|integer|min:0|max:200',
      'date' => 'nullable|integer|min:0|max:200', 'service' => 'nullable|integer|min:0|max:200', 'price' => 'nullable|integer|min:0|max:200',
      'price2' => 'nullable|integer|min:0|max:200', 'notes' => 'nullable|integer|min:0|max:200']);
    $countPriced = $r->boolean('count_priced');
    $info = Crm::rows(Storage::path('crm/import.csv'));
    abort_unless($info['ok'], 422);
    $get = fn (array $row, string $f) => isset($map[$f]) && $map[$f] !== null ? trim((string) ($row[$map[$f]] ?? '')) : '';
    $agg = []; $skipped = [];
    foreach (array_slice($info['rows'], 1) as $i => $row) {
      $phone = Crm::firstPhone($get($row, 'phone'));
      if (!$phone) { $skipped[] = ($i + 2) . ': ' . $get($row, 'phone'); continue; }
      $date = Crm::parseDate($get($row, 'date'));
      $price = Crm::money($get($row, 'price')) + Crm::money($get($row, 'price2'));
      $e = $agg[$phone] ?? ['name' => '', 'address' => '', 'service' => '', 'date' => null, 'n' => 0, 'spent' => 0, 'notes' => ''];
      if ($price > 0 || !$countPriced) $e['n']++;   // optionally, rows without a price (notes, calls) are not counted as orders
      $e['spent'] += $price;
      if (!$e['date'] || ($date && $date->gte($e['date']))) {
        $e['date'] = $date ?: $e['date'];
        foreach (['name', 'address', 'service'] as $f) if ($get($row, $f) !== '') $e[$f] = $get($row, $f);
      }
      if ($e['notes'] === '' && $get($row, 'notes') !== '') $e['notes'] = $get($row, 'notes');
      $agg[$phone] = $e;
    }
    foreach ($agg as $phone => $e) {
      $c = Contact::firstOrNew(['phone' => $phone]);
      $c->fill(['name' => $e['name'] ?: $c->name, 'address' => $e['address'] ?: $c->address, 'last_service' => $e['service'] ?: $c->last_service,
        'last_date' => $e['date'] ?: $c->last_date, 'orders_count' => $e['n'], 'total_spent' => $e['spent'], 'notes' => $c->notes ?: ($e['notes'] ?: null)]);
      if (!$c->exists) $c->source = 'excel';
      $c->save();
    }
    return redirect('/admin/crm')->with('imported', ['contacts' => count($agg), 'rows' => count($info['rows']) - 1, 'skipped' => $skipped]);
  }

  // ---- reminders (every ~2 months): WhatsApp by hand, e-mail automatically
  public function reminders(Request $r) {
    $days = max(7, min(365, (int) $r->query('days', 60)));
    $list = array_map(fn ($v) => $v + ['text' => Crm::message($v['lang'], $v['name'] ?: '', $v['last']->format('d.m.Y'))], Crm::due($days));
    $emails = User::whereNotNull('email')->where('marketing_ok', true)->pluck('phone')->all();
    $emailCount = count(array_filter($list, fn ($v) => in_array($v['phone'], $emails, true)));
    return view('admin.reminders', ['list' => $list, 'days' => $days, 'emailCount' => $emailCount, 'cronKey' => (string) config('notify.cron_key')]);
  }

  public function markReminded(Request $r) {
    $d = $r->validate(['phone' => 'required|string|max:20', 'name' => 'nullable|string|max:100', 'optout' => 'nullable']);
    $c = Contact::firstOrNew(['phone' => $d['phone']]);
    if (!$c->exists) { $c->name = $d['name'] ?? null; $c->source = 'site'; }
    if ($r->boolean('optout')) $c->remind = false; else $c->last_reminded_at = now();
    $c->save();
    return back();
  }

  public function emailNow() { return back()->with('email_result', Reminders::sendEmails()); }
}
