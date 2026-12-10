<?php
namespace App\Support;

use App\Models\Contact;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class Crm {
  private const MONTHS = ['հունվ' => 1, 'հնվ' => 1, 'փետ' => 2, 'փտվ' => 2, 'մար' => 3, 'մրտ' => 3, 'ապր' => 4, 'մայ' => 5, 'մյս' => 5, 'հունիս' => 6, 'հնս' => 6,
    'հուլ' => 7, 'հլս' => 7, 'օգս' => 8, 'սեպ' => 9, 'սպտ' => 9, 'հոկ' => 10, 'հկտ' => 10, 'նոյ' => 11, 'նյմ' => 11, 'դեկ' => 12, 'դկտ' => 12];

  /** First valid Armenian number in a cell like "094521888, 077123456". */
  public static function firstPhone(string $cell): ?string {
    foreach (preg_split('/[,;\/\n]+/u', $cell) as $part) {
      $part = trim($part);
      if ($part !== '' && Phone::valid($part)) return Phone::norm($part);
    }
    return null;
  }

  /** An amount of money from a cell: "40000", "40 000", "25000 երկու բաժ". Text such as an address gives 0, and so does anything below 500 (not a price). */
  public static function money(string $s): int {
    if (!preg_match('/^\s*(\d[\d\s.,]*)/u', $s, $m)) return 0;
    $n = (int) preg_replace('/\D/', '', $m[1]);
    return $n >= 500 && $n <= 10000000 ? $n : 0;
  }

  /** "11.12.2026", "2026-12-11", "11/12/2026" or "Նոյ 29" (current year assumed). */
  public static function parseDate(string $s): ?Carbon {
    $s = trim($s);
    if ($s === '') return null;
    foreach (['d.m.Y', 'd/m/Y', 'Y-m-d', 'd.m.y', 'd-m-Y'] as $f) {
      try {
        $d = Carbon::createFromFormat('!' . $f, $s); $err = Carbon::getLastErrors();
        if ($d && (!$err || ($err['warning_count'] == 0 && $err['error_count'] == 0)) && $d->year >= 2000 && $d->year <= 2100) return $d;
      } catch (\Throwable) {}
    }
    if (preg_match('/^(\p{L}+)\.?\s*(\d{1,2})$/u', $s, $m)) {
      $name = mb_strtolower($m[1]); $month = null; $best = 0;
      foreach (self::MONTHS as $k => $v) if (str_starts_with($name, $k) && mb_strlen($k) > $best) { $month = $v; $best = mb_strlen($k); }
      if ($month && checkdate($month, (int) $m[2], (int) now()->format('Y'))) {
        $d = Carbon::create((int) now()->format('Y'), $month, (int) $m[2]);
        return $d->gt(now()->addDays(31)) ? $d->subYear() : $d;
      }
    }
    return null;
  }

  /** Reads a CSV saved from Excel ("CSV UTF-8"). Returns ['ok', 'rows', 'delimiter']. */
  public static function rows(string $abs, ?int $limit = null): array {
    $raw = (string) file_get_contents($abs, false, null, 0, 200000);
    $raw = ltrim($raw, "\xEF\xBB\xBF");
    $cut = strrpos($raw, "\n");
    if ($cut !== false) $raw = substr($raw, 0, $cut);
    if ($raw === '' || !mb_check_encoding($raw, 'UTF-8')) return ['ok' => false, 'rows' => [], 'delimiter' => ','];
    $first = strtok($raw, "\n"); $best = ','; $bc = -1;
    foreach ([',', ';', "\t"] as $d) { $c = substr_count($first, $d); if ($c > $bc) { $bc = $c; $best = $d; } }
    $fh = fopen($abs, 'r');
    if (fread($fh, 3) !== "\xEF\xBB\xBF") rewind($fh);
    $rows = [];
    while (($row = fgetcsv($fh, 0, $best, '"', '\\')) !== false) {
      if ($row === [null] || !array_filter($row, fn ($v) => trim((string) $v) !== '')) continue;
      $rows[] = $row;
      if ($limit && count($rows) >= $limit) break;
    }
    fclose($fh);
    return ['ok' => true, 'rows' => $rows, 'delimiter' => $best];
  }

  /** Suggests which column holds what: first by header names, then (phone, date) by looking at the data itself, so columns without a header work too. */
  public static function guess(array $headers): array {
    $kw = ['phone' => ['հեռ', 'tel', 'phone', 'тел'], 'name' => ['պատվիրատու', 'անուն', 'name', 'имя'], 'address' => ['հասցե', 'address', 'адрес'],
      'date' => ['ամսաթիվ', 'date', 'дата'], 'service' => ['տեսակ', 'ծառայ', 'type', 'service'], 'price' => ['գումար', 'գին', 'price', 'сумма'],
      'price2' => ['քիմմաք'], 'notes' => ['նշում', 'մեկնաբ', 'note', 'comment']];
    $out = array_fill_keys(array_keys($kw), '');
    $used = [];
    foreach ($kw as $field => $words) {
      foreach ($headers as $i => $h) {
        $h = mb_strtolower(trim((string) $h));
        if ($h === '' || in_array($i, $used, true)) continue;
        foreach ($words as $w) if (str_contains($h, $w)) { $out[$field] = (string) $i; $used[] = $i; continue 3; }
      }
    }
    try {
      $sample = array_slice(self::rows(Storage::path('crm/import.csv'), 60)['rows'] ?? [], 1);
    } catch (\Throwable) { $sample = []; }
    foreach (['phone' => fn ($v) => self::firstPhone($v) !== null, 'date' => fn ($v) => self::parseDate($v) !== null] as $field => $test) {
      if ($out[$field] !== '') continue;
      foreach (array_keys($headers) as $i) {
        if (in_array($i, $used, true)) continue;
        $cells = array_filter(array_map(fn ($r) => trim((string) ($r[$i] ?? '')), $sample), fn ($v) => $v !== '');
        if (count($cells) >= 3 && count(array_filter($cells, $test)) / count($cells) >= 0.6) { $out[$field] = (string) $i; $used[] = $i; break; }
      }
    }
    return $out;
  }

  /** Customers who should hear from us again: last service at least $days ago, not opted out, not reminded recently. */
  public static function due(int $days = 60): array {
    $limit = now()->subDays($days)->startOfDay();
    $contacts = Contact::all()->keyBy('phone');
    $map = [];
    foreach ($contacts as $p => $c) $map[$p] = ['name' => $c->name, 'last' => $c->last_date, 'service' => $c->last_service, 'lang' => 'hy'];
    foreach (Order::where('status', '!=', 'cancelled')->get() as $o) {
      $p = Phone::norm($o->phone);
      $cur = $map[$p] ?? ['name' => $o->name, 'last' => null, 'service' => '', 'lang' => $o->lang];
      if (!$cur['last'] || $o->date->gt($cur['last'])) { $cur = ['name' => $o->name, 'last' => $o->date, 'service' => $o->summary(), 'lang' => $o->lang]; }
      $map[$p] = $cur;
    }
    $optout = User::where('marketing_ok', false)->pluck('phone')->all();
    $out = [];
    foreach ($map as $p => $v) {
      $c = $contacts[$p] ?? null;
      if (!$v['last'] || $v['last']->gt($limit)) continue;
      if ($c && (!$c->remind || ($c->last_reminded_at && $c->last_reminded_at->gt(now()->subDays(50))))) continue;
      if (in_array($p, $optout, true)) continue;
      $out[] = $v + ['phone' => $p];
    }
    usort($out, fn ($a, $b) => $a['last']->timestamp <=> $b['last']->timestamp);
    return $out;
  }

  public static function message(string $lang, string $name, string $date): string {
    $link = url('/order');
    return match ($lang) {
      'ru' => "Здравствуйте, $name! Это Cleanzy. В последний раз мы убирали у вас $date. Если пора повторить, закажите здесь: $link или ответьте на это сообщение. Если не хотите получать напоминания, напишите «Нет».",
      'en' => "Hello $name! This is Cleanzy. We last cleaned for you on $date. If it is time again, book here: $link or just reply to this message. If you do not want reminders, reply \"No\".",
      default => "Բարև $name, Cleanzy-ից ենք։ Վերջին անգամ մաքրել ենք $date-ին։ Եթե ժամանակն է նորից մաքրելու, պատվիրեք այստեղ՝ $link կամ պատասխանեք այս հաղորդագրությանը։ Եթե չեք ուզում հիշեցումներ ստանալ, գրեք «Ոչ»։",
    };
  }
}
