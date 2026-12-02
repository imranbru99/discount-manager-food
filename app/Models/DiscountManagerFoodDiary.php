<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountManagerFoodDiary extends Model
{
    protected $table = 'b0135_diary';

    protected $fillable = ['entry_title', 'entry_body', 'attachment_ref', 'minutes_spent', 'cost_impact', 'next_step'];

    protected $casts = ['cost_impact' => 'decimal:2'];
}
