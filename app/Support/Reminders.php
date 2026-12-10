<?php
namespace App\Support;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class Reminders {
  /** E-mails the due customers who have an e-mail address in their account and agreed to reminders. Returns ['sent' => n, 'failed' => n]. */
  public static function sendEmails(int $days = 60): array {
    $sent = 0; $failed = 0;
    $subject = ['hy' => 'Cleanzy՝ ժամանակն է նորից մաքրելու', 'ru' => 'Cleanzy: пора повторить уборку', 'en' => 'Cleanzy: time for another cleaning'];
    $stop = ['hy' => 'Հիշեցումներից հրաժարվելու համար՝ ', 'ru' => 'Чтобы отказаться от напоминаний: ', 'en' => 'To stop these reminders: '];
    foreach (Crm::due($days) as $v) {
      $user = User::where('phone', $v['phone'])->first();
      if (!$user || !$user->email || !$user->marketing_ok || $user->blocked) continue;
      $lang = in_array($v['lang'], ['hy', 'ru', 'en'], true) ? $v['lang'] : 'hy';
      $text = Crm::message($lang, $v['name'] ?: $user->name, $v['last']->format('d.m.Y')) . "\n\n" . $stop[$lang] . URL::signedRoute('unsubscribe', ['user' => $user->id]);
      try {
        Mail::raw($text, fn ($m) => $m->to($user->email)->subject($subject[$lang]));
        $c = Contact::firstOrNew(['phone' => $v['phone']]);
        if (!$c->exists) { $c->name = $v['name']; $c->source = 'site'; }
        $c->last_reminded_at = now(); $c->save();
        $sent++;
      } catch (\Throwable $e) { report($e); $failed++; }
    }
    return ['sent' => $sent, 'failed' => $failed];
  }
}
