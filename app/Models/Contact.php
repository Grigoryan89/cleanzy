<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model { protected $guarded = []; protected $casts = ['last_date' => 'date', 'last_reminded_at' => 'datetime', 'remind' => 'boolean']; }
