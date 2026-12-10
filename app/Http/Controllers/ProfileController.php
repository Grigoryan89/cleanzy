<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller {
  public function update(Request $r) {
    abort_unless(Auth::check(), 403);
    $d = $r->validate(['lang' => 'required|in:hy,ru,en', 'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore(Auth::id())]]);
    Auth::user()->forceFill(['email' => $d['email'] ?: null, 'marketing_ok' => $r->boolean('marketing_ok')])->save();
    return redirect(url(trim(config('site.locales')[$d['lang']] . '/account', '/')) . '#profile')->with('saved', true);
  }
}
