<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiLocationCrew extends Model
{
    protected $table = 'b0963_crew';

    protected $fillable = ['crew_name', 'role_title', 'hired_on', 'active_crew', 'badge_code', 'language_name'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean'];
}
