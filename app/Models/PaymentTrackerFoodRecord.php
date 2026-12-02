<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerFoodRecord extends Model
{
    protected $table = 'b0138_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'allergy_flag', 'location_name'];

    protected $casts = ['bill_total' => 'decimal:2', 'allergy_flag' => 'boolean'];
}
