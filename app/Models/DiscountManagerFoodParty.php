<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountManagerFoodParty extends Model
{
    protected $table = 'b0135_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'due_on', 'source_name'];

    protected $casts = ['due_on' => 'date'];
}
