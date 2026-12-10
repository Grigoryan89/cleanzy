<?php
namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

/** Tells the owner about something new: by e-mail, and instantly on the phone through Telegram when it is set up. */
class Notify {
  public static function admin(string $subject, string $body): void {
    try { Mail::raw($body, fn ($m) => $m->to(config('cleanzy.notify_email'))->subject($subject)); } catch (\Throwable $e) { report($e); }
    $token = config('notify.telegram_token'); $chat = config('notify.telegram_chat');
    if ($token && $chat) {
      try { Http::timeout(5)->post("https://api.telegram.org/bot$token/sendMessage", ['chat_id' => $chat, 'text' => "$subject\n$body"]); } catch (\Throwable $e) { report($e); }
    }
  }
}
