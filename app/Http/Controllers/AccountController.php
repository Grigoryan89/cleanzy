<?php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Rules\ArmenianPhone;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller {
  private function lu(string $loc, string $p = ''): string { return url(trim(config('site.locales')[$loc] . '/' . $p, '/')); }
  private function page(string $view, string $loc, string $path, array $extra = []) {
    $t = config('order_ui.acc_my.' . $loc);
    return view($view, PageController::ctx($loc, $path, "$t | Cleanzy", $t) + $extra);
  }

  public function loginForm(string $loc) { return $this->page('account.login', $loc, 'login'); }
  public function registerForm(string $loc) { return $this->page('account.register', $loc, 'register'); }

  public function index(string $loc) {
    if (!Auth::check()) return redirect($this->lu($loc, 'login'));
    return $this->page('account.index', $loc, 'account', ['orders' => Order::where('user_id', Auth::id())->latest()->get()]);
  }

    public function login(Request $r) {
        $d = $r->validate(['lang' => 'required|in:hy,ru,en', 'phone' => 'required|string|max:32', 'password' => 'required|string|max:100']);
        if (!Phone::valid($d['phone'])) {
            return back()->withInput($r->only('phone'))->withErrors(['login' => 'badphone']);
        }
        $phone = Phone::norm($d['phone']);
        if (!User::where('phone', $phone)->exists()) {
            return back()->withInput($r->only('phone'))->withErrors(['login' => 'nouser']);
        }
        if (!Auth::attempt(['phone' => $phone, 'password' => $d['password']], true)) {
            return back()->withInput($r->only('phone'))->withErrors(['login' => 'badpass']);
        }
        $r->session()->regenerate();
        return redirect($this->lu($d['lang'], 'account'));
    }

  public function register(Request $r) {
    $d = $r->validate([
      'lang' => 'required|in:hy,ru,en', 'name' => 'required|string|max:100',
      'phone' => ['required', new ArmenianPhone], 'password' => 'required|string|min:6|max:100|confirmed',
    ]);
    $phone = Phone::norm($d['phone']);
    if (User::where('phone', $phone)->exists()) return back()->withInput($r->only('name', 'phone'))->withErrors(['phone' => 'used']);
    $u = User::forceCreate(['name' => $d['name'], 'phone' => $phone, 'password' => Hash::make($d['password'])]);
    Auth::login($u, true);
    $r->session()->regenerate();
    return redirect($this->lu($d['lang'], 'account'));
  }

  public function logout(Request $r) {
    Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
    return redirect('/');
  }

  /** "Repeat order": opens the booking form pre-filled with the old order (date and time are left empty). */
  public function repeat(Request $r, Order $order) {
    abort_unless(Auth::check() && $order->user_id === Auth::id(), 404);
    $loc = in_array($r->query('l'), ['hy', 'ru', 'en']) ? $r->query('l') : 'hy';
    $d = $order->details ?? [];
    return redirect($this->lu($loc, 'order'))->withInput([
      'service' => $order->service, 'mode' => $d['mode'] ?? 'full', 'area' => $d['area'] ?? 60, 'workers' => $d['workers'] ?? 1,
      'extras' => $d['extras'] ?? [], 'parts' => $d['parts'] ?? [], 'items' => $d['items'] ?? [], 'other_desc' => $d['other'] ?? '',
      'name' => $order->name, 'phone' => $order->phone, 'address' => $order->address,
    ]);
  }
}
