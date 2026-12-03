<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionExtraCash extends Model
{
    protected $table = 'b0913_cash';

    protected $fillable = ['reference_code', 'currency_code', 'late_fee', 'approved_flag', 'tax_amount', 'money_state'];

    protected $casts = ['late_fee' => 'decimal:2', 'approved_flag' => 'boolean', 'tax_amount' => 'decimal:2'];
}
