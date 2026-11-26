<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminLoginController extends Controller {
  public function loginForm() { return view('admin.login'); }

  public function login(Request $r) {
    $pw = (string) config('cleanzy.admin_password');
    $unset = $pw === '' || $pw === 'change-me';
    if ($unset || !hash_equals($pw, (string) $r->input('password'))) {
      return back()->withErrors(['password' => 'bad'])->with('unset', $unset);
    }
    $r->session()->regenerate();
    $r->session()->put('admin_ok', true);
    return redirect('/admin');
  }

  public function logout(Request $r) {
    $r->session()->forget('admin_ok');
    return redirect('/admin/login');
  }
}
