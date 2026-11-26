<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;

class Pricing {
  /** Prices: defaults from config/cleanzy.php, overridden by values saved on the admin "Prices" page. */
  public static function all(): array {
    static $memo = null;
    if ($memo !== null) return $memo;
    $d = config('cleanzy.prices');
    try { $db = DB::table('settings')->pluck('value', 'name')->all(); } catch (\Throwable) { $db = []; }
    foreach ($db as $k => $v) if (array_key_exists($k, $d)) $d[$k] = (int) $v;
    return $memo = $d;
  }

  /** Replace {seasonal_rate}-style tokens in site texts with the live price. */
  public static function fill(string $text, string $loc = 'hy'): string {
    $sep = $loc === 'en' ? ',' : ' ';
    return preg_replace_callback('/\{(\w+)\}/', fn ($m) => number_format(self::all()[$m[1]] ?? 0, 0, '', $sep), $text);
  }

  /** @return array{0:int,1:bool} [estimated total, true if the real price may be higher ("from")] */
  public static function estimate(array $d): array {
    $p = self::all();
    $s = $d['service'];
    $total = 0;
    if ($s === 'dry') {
      foreach (['sofa', 'sofa_pillows', 'mattress'] as $i) $total += (int) ($d['items'][$i] ?? 0) * $p["dry_$i"];
      return [$total, true];
    }
    if ($s === 'seasonal' && ($d['mode'] ?? 'full') === 'partial') return [$p['partial_min'], true];
    $w = ((int) ($d['workers'] ?? 1)) === 2 ? 2 : 1;
    $total = max((int) ($d['area'] ?? 0) * $p["{$s}_rate"], $p["{$s}_min$w"]);
    if ($s === 'seasonal') foreach ($d['extras'] ?? [] as $e) $total += $p["extra_$e"];
    return [$total, false];
  }
}
