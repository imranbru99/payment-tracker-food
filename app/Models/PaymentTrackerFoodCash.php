<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerFoodCash extends Model
{
    protected $table = 'b0138_cash';

    protected $fillable = ['money_title', 'tax_amount', 'paid_amount', 'reference_code', 'chase_on', 'currency_code'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
