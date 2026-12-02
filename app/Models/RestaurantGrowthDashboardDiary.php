<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantGrowthDashboardDiary extends Model
{
    protected $table = 'b0144_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'witness_name', 'next_step', 'happened_on', 'happened_at'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
