<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoHeader extends Model
{
    protected $table = 'po_headers';

    protected $casts = [
        'pr_ids' => 'array',
        'date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected $fillable = [
        'po_no', 'date', 'division_id', 'division_name', 'pr_ids', 'supplier_id', 'supplier_name', 'total_amount', 'remark',
        'shipping_bearer','payment_type','payment_term',
        'created_by','created_date','lastmodified_by','lastmodified_date','is_deleted','deleted_by','deleted_date'
    ];

    public function items()
    {
        return $this->hasMany(PoItem::class, 'po_id');
    }
}
