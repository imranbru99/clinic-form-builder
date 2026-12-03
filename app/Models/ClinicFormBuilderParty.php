<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicFormBuilderParty extends Model
{
    protected $table = 'b0316_party';

    protected $fillable = ['patient_name', 'chart_no', 'visit_count', 'next_visit', 'contact_name', 'priority_band'];

    protected $casts = ['next_visit' => 'date'];
}
