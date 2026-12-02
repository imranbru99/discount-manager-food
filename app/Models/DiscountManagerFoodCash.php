<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountManagerFoodCash extends Model
{
    protected $table = 'b0135_cash';

    protected $fillable = ['money_title', 'net_amount', 'currency_code', 'late_fee', 'approved_flag', 'money_note'];

    protected $casts = ['net_amount' => 'decimal:2', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
