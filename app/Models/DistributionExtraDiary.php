<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionExtraDiary extends Model
{
    protected $table = 'b0913_diary';

    protected $fillable = ['entry_title', 'happened_on', 'happened_at', 'follow_up_on', 'severity', 'next_step'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
