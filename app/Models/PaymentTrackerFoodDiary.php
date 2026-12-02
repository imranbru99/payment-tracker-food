<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerFoodDiary extends Model
{
    protected $table = 'b0138_diary';

    protected $fillable = ['entry_title', 'witness_name', 'attachment_ref', 'minutes_spent', 'cost_impact', 'diary_note'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
