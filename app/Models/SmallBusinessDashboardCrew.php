<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBusinessDashboardCrew extends Model
{
    protected $table = 'b0918_crew';

    protected $fillable = ['badge_code', 'crew_note', 'emergency_name', 'active_crew', 'review_on', 'overtime_ok'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date', 'overtime_ok' => 'boolean'];
}
