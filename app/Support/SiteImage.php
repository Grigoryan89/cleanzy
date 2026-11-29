<?php
namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Picture for a slot: the one uploaded in /admin/images, otherwise a file from public/images, otherwise null. */
class SiteImage {
  public static function get(string $key): ?string {
    static $map = null;
    if ($map === null) {
      try { $map = DB::table('settings')->where('name', 'like', 'img_%')->pluck('value', 'name')->all(); } catch (\Throwable) { $map = []; }
    }
    if (!empty($map["img_$key"])) return asset('storage/' . $map["img_$key"]);
    $base = str_starts_with($key, 'svc_') ? 'images/services/' . substr($key, 4) : "images/$key";
    foreach (['jpg', 'jpeg', 'webp', 'png', 'svg'] as $e) if (file_exists(public_path("$base.$e"))) return "/$base.$e";
    return null;
  }
}
