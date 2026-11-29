<?php
namespace App\Support;

class Phone {
    private const CODES = ['10','11','12','15','33','41','43','44','49','50','55','66','77','88','91','93','94','95','96','97','98','99'];

    /** 077123456, +374 77 123456, 00374 77 123456 -> 37477123456 */
    public static function norm(string $p): string {
        $d = preg_replace('/\D/', '', $p);
        if (str_starts_with($d, '00374')) $d = substr($d, 2);
        if (strlen($d) === 9 && $d[0] === '0') return '374' . substr($d, 1);
        return $d;
    }

    /** Real Armenian number: 374 + operator code + exactly 6 digits. */
    public static function valid(string $p): bool {
        $p = trim($p);
        if (!preg_match('/^\+?[0-9 ()\-]{9,22}$/', $p)) return false;
        $n = self::norm($p);
        if (!preg_match('/^374(\d{2})(\d{6})$/', $n, $m)) return false;
        $codes = config('cleanzy.phone_codes') ?: self::CODES;
        if (!in_array($m[1], $codes, true)) return false;
        return !preg_match('/^(\d)\1{5}$/', $m[2]);
    }

    /** 37477123456 -> +374 77 123456 */
    public static function format(string $n): string { return '+374 ' . substr($n, 3, 2) . ' ' . substr($n, 5); }
}
