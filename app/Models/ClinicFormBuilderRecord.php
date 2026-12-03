<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicFormBuilderRecord extends Model
{
    protected $table = 'b0316_record';

    protected $fillable = ['chart_no', 'clinician_name', 'fee_amount', 'opened_on', 'money_amount', 'external_ref'];

    protected $casts = ['fee_amount' => 'decimal:2', 'opened_on' => 'date', 'money_amount' => 'decimal:2'];
}
