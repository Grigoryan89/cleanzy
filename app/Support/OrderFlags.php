<?php
namespace App\Support;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderFlags {
  /** The owner may rate from the day after the service, once the order is Done or at least price-confirmed (so a forgotten "Done" does not block rating). */
  public static function canRate(Order $o, bool $rated): bool {
    return !$rated && in_array($o->status, ['done', 'price_confirmed'], true) && Auth::check() && Auth::id() === $o->user_id && now()->startOfDay()->gt($o->date);
  }

  /** Cancelling is possible until the day of the service has passed and the order is not finished. */
  public static function canCancel(Order $o): bool {
    return in_array($o->status, ['new', 'price_confirmed'], true) && $o->date->gte(now()->startOfDay());
  }
}
