<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantGrowthDashboardCash extends Model
{
    protected $table = 'b0144_cash';

    protected $fillable = ['money_title', 'tax_amount', 'money_state', 'reference_code', 'late_fee', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
