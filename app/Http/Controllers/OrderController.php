<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderRating;
use App\Models\Worker;
use App\Rules\ArmenianPhone;
use App\Services\Pricing;
use App\Support\Capacity;
use App\Support\Notify;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class OrderController extends Controller {
  private function taken(string $date): array { return Capacity::takenSlots($date); }

  public function slots(Request $r) { return response()->json($this->taken((string) $r->query('date'))); }

  public function store(Request $r) {
    if ($r->filled('website')) return back(); // honeypot: bots fill this hidden field
    $loc = in_array($r->input('lang'), ['hy', 'ru', 'en'], true) ? $r->input('lang') : 'hy';
    $reg = url(trim(config('site.locales')[$loc] . '/register', '/'));
    if (!Auth::check()) return redirect($reg)->with('need', true);   // an account is required, so the customer can rate us later
    if (Auth::user()->blocked) { Auth::logout(); return redirect($reg)->withErrors(['login' => 'blocked']); }
    $d = $r->validate([
      'lang' => 'required|in:hy,ru,en',
      'service' => 'required|in:seasonal,renovation,dry',
      'mode' => 'nullable|in:full,partial',
      'area' => 'nullable|integer|min:10|max:5000',
      'workers' => 'nullable|in:1,2',
      'parts.windows' => 'nullable|integer|min:0|max:100', 'parts.bathrooms' => 'nullable|integer|min:0|max:20',
      'extras' => 'array', 'extras.*' => 'in:fridge,oven,balcony',
      'items.*' => 'nullable|integer|min:0|max:20', 'other_desc' => 'nullable|string|max:500',
      'media' => 'array|max:5', 'media.*' => 'file|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/quicktime|max:51200',
      'date' => 'required|date|after_or_equal:today',
      'time' => ['required', Rule::in(config('cleanzy.slots'))],
      'name' => 'required|string|max:100',
      'phone' => ['required', new ArmenianPhone],
      'address' => 'required|string|max:255',
      'notes' => 'nullable|string|max:1000',
    ]);
    $s = $d['service']; $mode = $s === 'seasonal' ? ($d['mode'] ?? 'full') : 'full';
    $errors = [];
    if ($s !== 'dry' && $mode === 'full' && empty($d['area'])) $errors['area'] = 'required';
    if ($s === 'seasonal' && $mode === 'partial' && !array_sum($d['parts'] ?? [])) $errors['parts'] = 'required';
    if ($s === 'dry' && !array_sum($d['items'] ?? []) && empty($d['other_desc'])) $errors['items'] = 'required';
    if (in_array($d['time'], $this->taken($d['date']))) $errors['time'] = 'taken';
    if ($errors) return back()->withInput()->withErrors($errors);

    $details = ['mode' => $mode] + match (true) {
      $s === 'dry' => ['items' => $d['items'] ?? [], 'other' => $d['other_desc'] ?? ''],
      $mode === 'partial' => ['parts' => $d['parts'] ?? []],
      default => ['area' => (int) $d['area'], 'workers' => (int) ($d['workers'] ?? 1), 'extras' => $s === 'seasonal' ? ($d['extras'] ?? []) : []],
    };
    [$est, $from] = Pricing::estimate(['service' => $s] + $details); // the price is always computed on the server

    $media = [];
    foreach ($r->file('media', []) as $f) $media[] = $f->store('orders', 'public');

    $o = Order::create([
      'token' => Str::random(32), 'user_id' => Auth::id(), 'service' => $s, 'details' => $details, 'media' => $media,
      'date' => $d['date'], 'time' => $d['time'], 'name' => $d['name'], 'phone' => Phone::format(Phone::norm($d['phone'])),
      'address' => $d['address'], 'notes' => $d['notes'] ?? null, 'estimate' => $est, 'estimate_from' => $from, 'lang' => $d['lang'], 'source' => 'site',
    ]);
    Notify::admin("Cleanzy: նոր պատվեր #{$o->id}", "{$o->summary()}\n{$o->name} {$o->phone}\n{$o->address}\n{$d['date']} {$d['time']}\n" . url('/admin'));
    return redirect("/status/{$o->token}?l={$d['lang']}");
  }

  public function status(Request $r, string $token) {
    $o = Order::where('token', $token)->firstOrFail();
    $loc = in_array($r->query('l'), ['hy', 'ru', 'en'], true) ? $r->query('l') : $o->lang;
    $ui = config('order_ui');
    return view('status', PageController::ctx($loc, 'order', $ui['title'][$loc], $ui['title'][$loc]) + [
      'o' => $o, 'workers' => Worker::whereIn('id', $o->workers ?? [])->get(), 'rated' => OrderRating::where('order_id', $o->id)->exists(),
    ]);
  }
}
