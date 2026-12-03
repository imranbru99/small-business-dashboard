<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBusinessDashboardDiary extends Model
{
    protected $table = 'b0918_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'entry_body', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'public_flag' => 'boolean'];
}
