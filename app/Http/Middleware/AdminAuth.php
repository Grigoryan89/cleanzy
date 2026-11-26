<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminAuth {
  public function handle(Request $r, Closure $next) {
    if ($r->session()->get('admin_ok') === true) return $next($r);
    return redirect('/admin/login');
  }
}
