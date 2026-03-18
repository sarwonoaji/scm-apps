<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrHeader extends Model
{
    protected $table = 'pr_headers';

    protected $fillable = [
        'pr_no', 'date', 'request_date',
        'division_id', 'division_name',
        'category_id', 'category_name',
        'remark',
        'is_posted',
        'isapprovedsupervisor','approvedsupervisor_by','approvedsupervisor_date',
        'isapprovedpurchasing','approvedpurchasing_date',
        'supervisor_rejected_by','supervisor_rejected_date',
        'approvedsupervisor_by_name','approvedpurchasing_by_name','supervisor_rejected_by_name',
        'supervisor_reject_reason','purchasing_reject_reason',
        'purchasing_rejected_by','purchasing_rejected_date','purchasing_rejected_by_name',
        'is_deleted', 'created_by', 'created_date', 'lastmodified_by', 'lastmodified_date', 'deleted_by', 'deleted_date',
        'is_in_po',
    ];

    protected $casts = [
        'date' => 'date',
        'request_date' => 'date',
        'is_posted' => 'boolean',
        'isapprovedsupervisor' => 'boolean',
        'isapprovedpurchasing' => 'boolean',
        'supervisor_rejected_date' => 'datetime',
        'is_deleted' => 'boolean',
        'created_date' => 'datetime',
        'lastmodified_date' => 'datetime',
        'deleted_date' => 'datetime',
        'approvedsupervisor_date' => 'datetime',
        'approvedpurchasing_date' => 'datetime',
        'is_in_po' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(PrItem::class, 'pr_id');
    }
}
