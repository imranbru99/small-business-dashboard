<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBusinessDashboardParty extends Model
{
    protected $table = 'b0918_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'account_note', 'priority_band', 'window_end'];

    protected $casts = ['window_end' => 'datetime'];
}
