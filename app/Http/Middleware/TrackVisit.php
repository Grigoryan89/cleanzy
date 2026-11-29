<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/** Counts page views. Stores a random cookie id, bot/human guess and the country code only; the IP address is never stored. */
class TrackVisit {
  private const BOTS = '/bot|crawl|spider|slurp|preview|monitor|facebookexternalhit|curl|wget|python|httpclient|headless|scrapy|go-http|java\/|libwww|axios|node-fetch|okhttp|lighthouse|pingdom|uptime|semrush|ahrefs|bytespider/i';

  public function handle(Request $r, Closure $next) {
    $res = $next($r);
    if (!$r->isMethod('GET') || $res->getStatusCode() !== 200) return $res;
    $ua = (string) $r->userAgent();
    $bot = $ua === '' || preg_match(self::BOTS, $ua) === 1;
    $botName = null;
    if ($bot) {
      preg_match('/(googlebot|bingbot|yandexbot|baiduspider|duckduckbot|facebookexternalhit|semrushbot|ahrefsbot|petalbot|applebot|gptbot|claudebot|ccbot|bytespider|[a-z]+bot)/i', $ua, $m);
      $botName = strtolower($m[1] ?? ($ua === '' ? 'no-user-agent' : 'other'));
    }
    $id = $r->cookie('cz_v') ?: Str::random(32);
    if (!$r->cookie('cz_v')) Cookie::queue('cz_v', $id, 60 * 24 * 365);
    $country = null;
    if (!$bot) {
      $country = $r->cookie('cz_c') ?: $this->country($r);
      if ($country && !$r->cookie('cz_c')) Cookie::queue('cz_c', $country, 60 * 24 * 30);
    }
    try {
      $row = DB::table('visits')->insertGetId([
        'day' => now()->toDateString(), 'visitor' => $id, 'user_id' => $r->user()?->id, 'path' => Str::limit('/' . ltrim($r->path(), '/'), 120, ''),
        'loc' => $r->route('loc') ?? 'hy', 'created_at' => now(), 'is_bot' => $bot, 'bot_name' => $botName, 'country' => $country, 'js_ok' => false,
      ]);
      if (!$bot) Cookie::queue('cz_last', (string) $row, 30);
    } catch (\Throwable $e) { report($e); }
    return $res;
  }

  private function country(Request $r): ?string {
    if ($c = $r->header('CF-IPCountry')) return strtoupper(substr($c, 0, 2)); // when the site sits behind Cloudflare
    if (!config('home.geo_lookup')) return null;
    $ip = $r->ip();
    if (!$ip || in_array($ip, ['127.0.0.1', '::1'], true)) return null;
    try {
      $j = Http::timeout(2)->get("https://ipwho.is/$ip")->json();
      return ($j['success'] ?? false) ? ($j['country_code'] ?? null) : null;
    } catch (\Throwable) { return null; }
  }
}
