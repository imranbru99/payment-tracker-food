<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerFoodParty extends Model
{
    protected $table = 'b0138_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'quantity_count', 'external_ref'];

    protected $casts = [];
}
