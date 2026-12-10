<?php
namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Order;
use App\Models\OrderRating;
use App\Models\Review;
use App\Models\User;
use App\Models\Worker;
use App\Models\WorkerRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminManageController extends Controller {
  // ---- orders
  public function update(Request $r, Order $order) {
    $d = $r->validate([
      'status' => ['required', Rule::in(['new', 'price_confirmed', 'done', 'cancelled'])],
      'final_price' => 'nullable|integer|min:0|max:10000000',
      'date' => 'nullable|date', 'time' => 'nullable|date_format:H:i',
      'workers' => 'array', 'workers.*' => 'integer|exists:workers,id',
    ]);
    if ($d['final_price'] !== null && $d['status'] === 'new') $d['status'] = 'price_confirmed';
    $order->update([
      'status' => $d['status'], 'final_price' => $d['final_price'], 'workers' => array_map('intval', $d['workers'] ?? []),
      'date' => $d['date'] ?? $order->date, 'time' => $d['time'] ?? $order->time,
      'cancelled_by' => $d['status'] === 'cancelled' ? ($order->cancelled_by ?: 'admin') : null,
    ]);
    return back();
  }

  public function delete(Order $order) {
    foreach ($order->media ?? [] as $m) Storage::disk('public')->delete($m);
    OrderRating::where('order_id', $order->id)->delete();
    WorkerRating::where('order_id', $order->id)->delete();
    $order->delete();
    return back();
  }

  // ---- customers and their messages
  public function customers() {
    return view('admin.customers', [
      'users' => User::orderByDesc('id')->get(),
      'orderCount' => Order::whereNotNull('user_id')->groupBy('user_id')->selectRaw('user_id, count(*) n')->pluck('n', 'user_id'),
      'unread' => ChatMessage::where('from_admin', false)->whereNull('read_at')->groupBy('user_id')->selectRaw('user_id, count(*) n')->pluck('n', 'user_id'),
    ]);
  }

  public function customer(User $user) {
    ChatMessage::where('user_id', $user->id)->where('from_admin', false)->whereNull('read_at')->update(['read_at' => now()]);
    return view('admin.customer', ['u' => $user, 'orders' => Order::where('user_id', $user->id)->latest()->get(), 'chat' => ChatMessage::where('user_id', $user->id)->orderBy('id')->get()]);
  }

  public function block(User $user) {
    $user->forceFill(['blocked' => !$user->blocked])->save();
    if ($user->blocked) { try { DB::table('sessions')->where('user_id', $user->id)->delete(); } catch (\Throwable) {} }
    return back();
  }

  public function reply(Request $r, User $user) {
    $d = $r->validate(['body' => 'required|string|max:1000']);
    ChatMessage::create(['user_id' => $user->id, 'from_admin' => true, 'body' => $d['body']]);
    return back();
  }

  // ---- ratings
  public function ratings() {
    $ratings = OrderRating::latest()->limit(100)->get();
    $orders = Order::whereIn('id', $ratings->pluck('order_id'))->get()->keyBy('id');
    return view('admin.ratings', [
      'ratings' => $ratings, 'orders' => $orders, 'workers' => Worker::all()->keyBy('id'),
      'perOrder' => WorkerRating::whereIn('order_id', $ratings->pluck('order_id'))->get()->groupBy('order_id'),
      'avg' => WorkerRating::groupBy('worker_id')->selectRaw('worker_id, avg(stars) a, count(*) n')->get(),
      'serviceAvg' => OrderRating::avg('service_stars'),
    ]);
  }

  public function publishRating(OrderRating $rating) {
    $o = Order::find($rating->order_id);
    if ($o && $rating->comment) Review::create(['name' => strtok((string) $o->name, ' '), 'text' => $rating->comment, 'stars' => $rating->service_stars, 'visible' => true]);
    return back();
  }
}
