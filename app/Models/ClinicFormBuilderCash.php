<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicFormBuilderCash extends Model
{
    protected $table = 'b0316_cash';

    protected $fillable = ['currency_code', 'late_fee', 'money_note', 'issued_on', 'net_amount', 'tax_amount'];

    protected $casts = ['late_fee' => 'decimal:2', 'issued_on' => 'date', 'net_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
