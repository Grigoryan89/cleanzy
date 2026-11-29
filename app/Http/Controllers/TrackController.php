<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** A tiny request sent by JavaScript: only real browsers run it, so it separates people from scripts. */
class TrackController extends Controller {
  public function beacon(Request $r) {
    $id = (int) $r->cookie('cz_last');
    if ($id > 0) { try { DB::table('visits')->where('id', $id)->update(['js_ok' => true]); } catch (\Throwable) {} }
    return response()->noContent();
  }
}
