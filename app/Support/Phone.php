<?php
namespace App\Support;

class Phone {
  /** Digits with the country code: +374 77 123456, 374 77 123456, 00374... and 077123456 all become 37477123456. */
  public static function norm(string $p): string {
    $d = preg_replace('/\D/', '', $p);
    if (str_starts_with($d, '00374')) $d = substr($d, 2);
    if (strlen($d) === 9 && $d[0] === '0') return '374' . substr($d, 1);
    return $d;
  }

  /** Only real Armenian numbers: 374 + operator/area code from config + exactly 6 digits. */
  public static function valid(string $p): bool {
    $p = trim($p);
    if (!preg_match('/^\+?[0-9 ()\-]{9,22}$/', $p)) return false;          // no letters or other symbols
    $n = self::norm($p);
    $codes = implode('|', array_map('preg_quote', config('cleanzy.phone_codes')));
    if (!preg_match("/^374($codes)(\d{6})$/", $n, $m)) return false;
    return !preg_match('/^(\d)\1{5}$/', $m[2]);                              // 000000, 111111 ... are not real numbers
  }

  /** 37477123456 -> +374 77 123456 */
  public static function format(string $n): string { return '+374 ' . substr($n, 3, 2) . ' ' . substr($n, 5); }
}
