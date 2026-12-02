<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountManagerFoodCrew extends Model
{
    protected $table = 'b0135_crew';

    protected $fillable = ['crew_name', 'hired_on', 'active_crew', 'overtime_ok', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
