<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantGrowthDashboardParty extends Model
{
    protected $table = 'b0144_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'contact_name', 'city_name', 'opened_on'];

    protected $casts = ['opened_on' => 'date'];
}
