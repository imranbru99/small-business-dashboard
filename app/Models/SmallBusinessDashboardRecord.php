<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBusinessDashboardRecord extends Model
{
    protected $table = 'b0918_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'channel_name', 'external_ref', 'source_name'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2'];
}
