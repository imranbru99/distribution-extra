<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionExtraParty extends Model
{
    protected $table = 'b0913_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'credit_ok', 'external_ref', 'renewal_on'];

    protected $casts = ['credit_ok' => 'boolean', 'renewal_on' => 'date'];
}
