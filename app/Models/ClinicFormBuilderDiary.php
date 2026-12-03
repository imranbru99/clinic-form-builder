<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicFormBuilderDiary extends Model
{
    protected $table = 'b0316_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'next_step', 'happened_at', 'follow_up_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime', 'follow_up_on' => 'date'];
}
