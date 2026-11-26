<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Counts page views per visitor. A random cookie id is used; no IP address or personal data is stored. */
class TrackVisit {
  public function handle(Request $r, Closure $next) {
    $res = $next($r);
    $ua = strtolower((string) $r->userAgent());
    if (!$r->isMethod('GET') || $res->getStatusCode() !== 200 || preg_match('/bot|crawl|spider|slurp|preview|monitor/', $ua)) return $res;
    $id = $r->cookie('cz_v') ?: Str::random(32);
    if (!$r->cookie('cz_v')) Cookie::queue('cz_v', $id, 60 * 24 * 365);
    try {
      DB::table('visits')->insert(['day' => now()->toDateString(), 'visitor' => $id, 'user_id' => $r->user()?->id,
        'path' => Str::limit('/' . ltrim($r->path(), '/'), 120, ''), 'loc' => $r->route('loc') ?? 'hy', 'created_at' => now()]);
    } catch (\Throwable $e) { report($e); }
    return $res;
  }
}
