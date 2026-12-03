<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiLocationDiary extends Model
{
    protected $table = 'b0963_diary';

    protected $fillable = ['entry_title', 'happened_on', 'attachment_ref', 'cost_impact', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
