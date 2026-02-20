<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',

        'unit_id',
        'unit_name',

        'currency_id',
        'currency_name',
        'currency_code',
        'currency_symbol',
        'currency_rate',

        'price',
        'active',

        'is_deleted',
        'created_by',
        'created_date',
        'lastmodified_by',
        'lastmodified_date',
        'deleted_by',
        'deleted_date',
    ];

    protected $casts = [
        'active' => 'boolean',
        'is_deleted' => 'boolean',
        'created_date' => 'datetime',
        'lastmodified_date' => 'datetime',
        'deleted_date' => 'datetime',
    ];
}
