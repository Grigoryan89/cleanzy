<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DayRule extends Model { protected $guarded = []; protected $casts = ['date' => 'date']; }
