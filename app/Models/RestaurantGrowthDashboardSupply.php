<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantGrowthDashboardSupply extends Model
{
    protected $table = 'b0144_supply';

    protected $fillable = ['supplier_name', 'contact_name', 'min_order', 'contract_until', 'supply_note', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
