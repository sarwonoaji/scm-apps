<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrItem extends Model
{
    protected $table = 'pr_items';

    protected $fillable = [
        'pr_id', 'product_id', 'product_code', 'product_name', 'quantity',
        'unit_id', 'unit_name',
        'currency_id', 'currency_name', 'currency_code', 'currency_symbol', 'currency_rate',
        'product_price', 'remark',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'currency_rate' => 'decimal:6',
        'product_price' => 'decimal:4',
    ];

    public function header()
    {
        return $this->belongsTo(PrHeader::class, 'pr_id');
    }
}
