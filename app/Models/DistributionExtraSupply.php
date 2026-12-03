<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistributionExtraSupply extends Model
{
    protected $table = 'b0913_supply';

    protected $fillable = ['supplier_name', 'item_name', 'sku_code', 'pack_qty', 'lead_days', 'preferred'];

    protected $casts = ['preferred' => 'boolean'];
}
