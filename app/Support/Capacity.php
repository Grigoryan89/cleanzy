<?php
namespace App\Support;

use App\Models\DayRule;
use App\Models\Order;
use App\Services\Pricing;

/** How many orders may start at the same hour on a date: a rule for that date (0 = day off), otherwise the "teams" price setting. */
class Capacity {
  public static function forDate(string $date): int {
    try { $r = DayRule::whereDate('date', $date)->first(); } catch (\Throwable) { $r = null; }
    return $r ? (int) $r->capacity : (int) Pricing::all()['teams'];
  }

  /** Start times that cannot be booked on this date. A day off returns every time. */
  public static function takenSlots(string $date): array {
    $cap = self::forDate($date);
    if ($cap <= 0) return config('cleanzy.slots');
    return Order::whereDate('date', $date)->where('status', '!=', 'cancelled')->get()->countBy('time')
      ->filter(fn ($c) => $c >= $cap)->keys()->all();
  }
}
