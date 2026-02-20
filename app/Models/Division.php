<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $fillable = [
        'code',
        'name',
        'is_deleted',
        'created_by',
        'created_date',
        'lastmodified_by',
        'lastmodified_date',
        'deleted_by',
        'deleted_date',
    ];

    protected $casts = [
        'is_deleted' => 'boolean',
        'created_date' => 'datetime',
        'lastmodified_date' => 'datetime',
        'deleted_date' => 'datetime',
    ];
}
