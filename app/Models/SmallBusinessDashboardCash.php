<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBusinessDashboardCash extends Model
{
    protected $table = 'b0918_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'currency_code', 'late_fee', 'paid_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
