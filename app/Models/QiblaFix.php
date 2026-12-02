<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QiblaFix extends Model
{
    protected $table = 'qibla_fixes';

    protected $fillable = ['place_name', 'bearing', 'fixed_on', 'method_name', 'confirmed', 'city_name', 'note'];

    protected $casts = ['fixed_on' => 'date', 'confirmed' => 'boolean'];
}
