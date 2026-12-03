<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MultiLocationSupply extends Model
{
    protected $table = 'b0963_supply';

    protected $fillable = ['supplier_name', 'item_name', 'next_delivery', 'contract_until', 'supply_note', 'tax_number'];

    protected $casts = ['next_delivery' => 'date', 'contract_until' => 'date'];
}
