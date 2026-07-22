<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DpwhItem extends Model
{
    protected $fillable = [
        'volume',
        'division',
        'part',
        'sub_part',
        'item_no',
        'item_title',
        'pay_item_no',
        'description',
        'unit',
        'remarks',
        'raw_data',
    ];

    protected $casts = [
        'raw_data' => 'array',
    ];
}
