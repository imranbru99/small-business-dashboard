<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmallBusinessDashboardSupply extends Model
{
    protected $table = 'b0918_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'last_cost', 'contact_name', 'supply_note'];

    protected $casts = ['last_cost' => 'decimal:2'];
}
