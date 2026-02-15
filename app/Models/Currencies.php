<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currencies extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'symbol',
        'name',
        'rate',
        'is_deleted',
        'created_by',
        'created_date',
        'lastmodified_by',
        'lastmodified_date',
        'deleted_by',
        'deleted_date',
    ];

    protected $casts = [
        'is_deleted'        => 'boolean',
        'created_date'      => 'datetime',
        'lastmodified_date' => 'datetime',
        'deleted_date'      => 'datetime',
    ];
}
