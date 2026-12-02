<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentTrackerFoodSupply extends Model
{
    protected $table = 'b0138_supply';

    protected $fillable = ['supplier_name', 'next_delivery', 'min_order', 'quality_ok', 'warehouse_name', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
