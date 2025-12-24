<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'code',
        'nama',
        'alamat',
        'pic',
        'tanggal_berdiri',
        'status_aktif',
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
        'tanggal_berdiri'   => 'date',
        'created_date'      => 'datetime',
        'lastmodified_date' => 'datetime',
        'deleted_date'      => 'datetime',
    ];
}
