<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiLocationRecord extends Model
{
    protected $table = 'b0963_record';

    protected $fillable = ['job_title', 'booked_for', 'due_on', 'reference_code', 'opened_on', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'due_on' => 'date', 'opened_on' => 'date'];
}
