<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountManagerFoodSupply extends Model
{
    protected $table = 'b0135_supply';

    protected $fillable = ['supplier_name', 'next_delivery', 'preferred', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
