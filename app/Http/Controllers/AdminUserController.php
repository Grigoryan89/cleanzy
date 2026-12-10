<?php
namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller {
  /** Deletes the account. Their orders stay in the history (just unlinked from the account). */
  public function delete(User $user) {
    Order::where('user_id', $user->id)->update(['user_id' => null]);
    ChatMessage::where('user_id', $user->id)->delete();
    try { DB::table('sessions')->where('user_id', $user->id)->delete(); } catch (\Throwable) {}
    $user->delete();
    return redirect('/admin/customers');
  }
}
