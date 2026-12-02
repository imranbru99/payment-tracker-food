<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerFoodCrew extends Model
{
    protected $table = 'b0138_crew';

    protected $fillable = ['crew_name', 'hired_on', 'skill_name', 'review_on', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'review_on' => 'date'];
}
