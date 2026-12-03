<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionExtraRecord extends Model
{
    protected $table = 'b0913_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'priority_band', 'renewal_on', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'renewal_on' => 'date'];
}
