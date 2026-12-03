<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionExtraCrew extends Model
{
    protected $table = 'b0913_crew';

    protected $fillable = ['station_name', 'review_on', 'overtime_ok', 'badge_code', 'emergency_name', 'hours_week'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
