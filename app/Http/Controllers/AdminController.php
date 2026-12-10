<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Worker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller {
    public function index(Request $r) {
        $q = Order::query()->orderByDesc('id');
        if ($r->filled('date')) $q->whereDate('date', $r->query('date'));
        if ($r->filled('worker')) $q->whereJsonContains('workers', (int) $r->query('worker'));
        if ($r->filled('status')) $q->where('status', $r->query('status'));
        return view('admin.orders', ['orders' => $q->paginate(30)->withQueryString(), 'workers' => Worker::orderBy('name')->get()]);
    }

  public function update(Request $r, Order $order) {
    $d = $r->validate([
      'status' => ['required', Rule::in(['new', 'price_confirmed', 'done', 'cancelled'])],
      'final_price' => 'nullable|integer|min:0|max:10000000',
      'workers' => 'array', 'workers.*' => 'integer|exists:workers,id',
    ]);
    if ($d['final_price'] !== null && $d['status'] === 'new') $d['status'] = 'price_confirmed'; // a price was set, so it is confirmed
    $order->update(['status' => $d['status'], 'final_price' => $d['final_price'], 'workers' => array_map('intval', $d['workers'] ?? [])]);
    return back();
  }

  public function prices() { return view('admin.prices', ['P' => \App\Services\Pricing::all()]); }

  public function savePrices(Request $r) {
    $keys = array_keys(config('cleanzy.prices'));
    $d = $r->validate(array_fill_keys($keys, 'required|integer|min:0|max:10000000'));
    DB::table('settings')->upsert(array_map(fn ($k) => ['name' => $k, 'value' => (string) $d[$k]], $keys), ['name'], ['value']);
    return back()->with('saved', true);
  }

  public function workers() { return view('admin.workers', ['workers' => Worker::orderByDesc('active')->orderBy('name')->get()]); }

  public function addWorker(Request $r) {
    Worker::create($r->validate(['name' => 'required|string|max:100', 'phone' => 'nullable|string|max:32']));
    return back();
  }

  public function toggleWorker(Worker $worker) { $worker->update(['active' => !$worker->active]); return back(); }

  public function messages() { return view('admin.messages', ['messages' => \App\Models\ContactMessage::latest()->limit(100)->get()]); }

  public function stats() {
    $from = now()->subDays(29)->toDateString();
    $days = DB::table('visits')->where('day', '>=', $from)->groupBy('day')->orderByDesc('day')
      ->selectRaw('day, count(distinct visitor) as v, count(distinct case when user_id is not null then visitor end) as reg')->get();
    $uniq = fn ($d) => DB::table('visits')->where('day', '>=', now()->subDays($d - 1)->toDateString())->distinct()->count('visitor');
    $orders = Order::where('created_at', '>=', $from);
    return view('admin.stats', [
      'days' => $days, 'u7' => $uniq(7), 'u30' => $uniq(30),
      'orders30' => (clone $orders)->count(), 'done30' => (clone $orders)->where('status', 'done')->count(),
      'revenue30' => (int) (clone $orders)->where('status', 'done')->sum('final_price'),
      'pages' => DB::table('visits')->where('day', '>=', $from)->groupBy('path')->orderByDesc('n')->limit(10)->selectRaw('path, count(*) as n')->get(),
    ]);
  }
}
