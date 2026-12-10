<?php
namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Order;
use App\Models\OrderRating;
use App\Models\WorkerRating;
use App\Support\Notify;
use App\Support\OrderFlags;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller {
  public function cancel(Request $r, string $token) {
    $o = Order::where('token', $token)->firstOrFail();
    abort_unless(OrderFlags::canCancel($o), 403);
    $o->update(['status' => 'cancelled', 'cancelled_by' => 'customer']);
    Notify::admin("Cleanzy: հաճախորդը չեղարկեց պատվեր #{$o->id}", "{$o->summary()}\n{$o->name} {$o->phone}\n{$o->date->format('d.m.Y')} {$o->time}");
    return back();
  }

  public function rate(Request $r, string $token) {
    $o = Order::where('token', $token)->firstOrFail();
    abort_unless(OrderFlags::canRate($o, OrderRating::where('order_id', $o->id)->exists()), 403);
    $d = $r->validate(['service_stars' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:1000', 'worker_stars' => 'array', 'worker_stars.*' => 'nullable|integer|between:1,5']);
    OrderRating::create(['order_id' => $o->id, 'service_stars' => $d['service_stars'], 'comment' => $d['comment'] ?? null]);
    foreach ($d['worker_stars'] ?? [] as $wid => $stars) {
      if ($stars && in_array((int) $wid, $o->workers ?? [], true)) WorkerRating::updateOrCreate(['order_id' => $o->id, 'worker_id' => (int) $wid], ['stars' => $stars]);
    }
    Notify::admin("Cleanzy: գնահատական #{$o->id}", "Ծառայություն՝ {$d['service_stars']}/5\n" . ($d['comment'] ?? ''));
    return back();
  }

  public function chat(Request $r) {
    abort_unless(Auth::check(), 403);
    $d = $r->validate(['lang' => 'required|in:hy,ru,en', 'body' => 'required|string|max:1000']);
    ChatMessage::create(['user_id' => Auth::id(), 'from_admin' => false, 'body' => $d['body']]);
    Notify::admin('Cleanzy: հաղորդագրություն հաճախորդից', Auth::user()->name . ' +' . Auth::user()->phone . "\n" . $d['body'] . "\n" . url('/admin/customers/' . Auth::id()));
    return redirect(url(trim(config('site.locales')[$d['lang']] . '/account', '/')) . '#chat');
  }
}
