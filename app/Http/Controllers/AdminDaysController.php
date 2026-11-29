<?php
namespace App\Http\Controllers;

use App\Models\DayRule;
use App\Services\Pricing;
use Illuminate\Http\Request;

class AdminDaysController extends Controller {
  public function index() {
    return view('admin.days', ['rules' => DayRule::whereDate('date', '>=', now()->toDateString())->orderBy('date')->get(), 'default' => Pricing::all()['teams']]);
  }

  public function save(Request $r) {
    $d = $r->validate(['date' => 'required|date|after_or_equal:today', 'capacity' => 'required|integer|min:0|max:50', 'note' => 'nullable|string|max:100']);
    DayRule::updateOrCreate(['date' => $d['date']], ['capacity' => $d['capacity'], 'note' => $d['note'] ?? null]);
    return back();
  }

  public function delete(DayRule $rule) { $rule->delete(); return back(); }
}
