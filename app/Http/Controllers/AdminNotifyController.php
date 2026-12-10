<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/** Sends a test notification and shows the real result, so you can see why letters do not arrive. */
class AdminNotifyController extends Controller {
  public function test() {
    $to = config('cleanzy.notify_email');
    $out = ['Փոստի եղանակ (MAIL_MAILER)՝ ' . config('mail.default'), 'Նամակը կուղարկվի՝ ' . $to];
    if (config('mail.default') === 'log') $out[] = "ԶԳՈՒՇԱՑՈՒՄ. MAIL_MAILER=log նշանակում է, որ նամակները ՉԵՆ ուղարկվում, այլ միայն գրվում են storage/logs/laravel.log ֆայլում։ .env-ում դիր SMTP կարգավորումներ։";
    try { Mail::raw('Cleanzy թեստային նամակ։ Եթե սա կարդում ես, էլ. փոստի ծանուցումները աշխատում են։', fn ($m) => $m->to($to)->subject('Cleanzy: թեստ')); $out[] = 'Էլ. փոստ՝ հրամանը կատարվեց (ստուգիր Inbox և Spam թղթապանակները)։'; }
    catch (\Throwable $e) { $out[] = 'Էլ. փոստ՝ ՍԽԱԼ՝ ' . $e->getMessage(); }
    $token = config('notify.telegram_token'); $chat = config('notify.telegram_chat');
    if ($token && $chat) {
      try { $r = Http::timeout(8)->post("https://api.telegram.org/bot$token/sendMessage", ['chat_id' => $chat, 'text' => 'Cleanzy: թեստ']); $out[] = $r->successful() ? 'Telegram՝ ուղարկվեց։' : 'Telegram՝ ՍԽԱԼ՝ ' . $r->body(); }
      catch (\Throwable $e) { $out[] = 'Telegram՝ ՍԽԱԼ՝ ' . $e->getMessage(); }
    } else { $out[] = 'Telegram՝ կարգավորված չէ (TELEGRAM_BOT_TOKEN և TELEGRAM_CHAT_ID .env-ում)։'; }
    return response(implode("\n\n", $out), 200, ['Content-Type' => 'text/plain; charset=utf-8']);
  }
}
