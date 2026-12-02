<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantGrowthDashboardRecord extends Model
{
    protected $table = 'b0144_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'due_on', 'source_name'];

    protected $casts = ['bill_total' => 'decimal:2', 'due_on' => 'date'];
}
