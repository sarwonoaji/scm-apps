<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PoItem extends Model
{
    protected $table = 'po_items';

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'currency_rate' => 'decimal:6',
    ];

    protected $fillable = [
        'po_id','pr_id','product_id','product_code','product_name','quantity','unit_id','unit_name',
        'currency_id','currency_name','currency_code','currency_symbol','currency_rate','unit_price','total_price','remark'
    ];

    public function header()
    {
        return $this->belongsTo(PoHeader::class, 'po_id');
    }
}
