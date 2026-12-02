<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountManagerFoodRecord extends Model
{
    protected $table = 'b0135_record';

    protected $fillable = ['ticket_no', 'table_code', 'cover_count', 'balance_due', 'renewal_on', 'sequence_no'];

    protected $casts = ['balance_due' => 'decimal:2', 'renewal_on' => 'date'];
}
