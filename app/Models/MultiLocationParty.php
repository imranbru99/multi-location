<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiLocationParty extends Model
{
    protected $table = 'b0963_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'priority_band', 'window_end', 'approved_flag'];

    protected $casts = ['window_end' => 'datetime', 'approved_flag' => 'boolean'];
}
