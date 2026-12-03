<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicFormBuilderSupply extends Model
{
    protected $table = 'b0316_supply';

    protected $fillable = ['sku_code', 'lead_days', 'next_delivery', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
