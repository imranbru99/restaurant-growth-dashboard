<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantGrowthDashboardCrew extends Model
{
    protected $table = 'b0144_crew';

    protected $fillable = ['crew_name', 'hours_week', 'station_name', 'review_on', 'overtime_ok', 'emergency_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
