<?php
namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Rules\ArmenianPhone;
use App\Support\Phone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller {
  public function store(Request $r) {
    if ($r->filled('website')) return back(); // honeypot
    $d = $r->validate([
      'lang' => 'required|in:hy,ru,en', 'name' => 'required|string|max:100',
      'phone' => ['required', new ArmenianPhone], 'email' => 'nullable|email|max:150', 'message' => 'required|string|max:2000',
    ]);
    $m = ContactMessage::create(['phone' => Phone::format(Phone::norm($d['phone']))] + $d);
    try {
      Mail::raw("Նոր հաղորդագրություն #{$m->id}\n{$m->name} {$m->phone} {$m->email}\n\n{$m->message}",
        fn ($x) => $x->to(config('cleanzy.notify_email'))->subject("Cleanzy: հաղորդագրություն #{$m->id}"));
    } catch (\Throwable $e) { report($e); }
    return redirect(url(trim(config('site.locales')[$d['lang']] . '/contact', '/')))->with('sent', true);
  }
}
