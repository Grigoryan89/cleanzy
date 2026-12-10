<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Reminders;

class CronController extends Controller {
  /** Called once a day by a cron job: https://cleanzy.am/cron/remind/<CRON_KEY> */
  public function remind(string $key) {
    $k = (string) config('notify.cron_key');
    abort_unless($k !== '' && hash_equals($k, $key), 404);
    return response()->json(Reminders::sendEmails());
  }

  /** Link at the bottom of every reminder e-mail (signed, so nobody can unsubscribe somebody else). */
  public function unsubscribe(User $user) {
    $user->forceFill(['marketing_ok' => false])->save();
    return response('Դուք հանվեցիք հիշեցումներից։ / Вы отписаны от напоминаний. / You have been unsubscribed from reminders. — Cleanzy', 200, ['Content-Type' => 'text/plain; charset=utf-8']);
  }
}
