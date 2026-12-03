<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicFormBuilderCrew extends Model
{
    protected $table = 'b0316_crew';

    protected $fillable = ['phone_no', 'active_crew', 'review_on', 'crew_note', 'language_name', 'shift_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
