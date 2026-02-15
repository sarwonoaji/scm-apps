<?php

namespace Database\Migrations\Concerns;

use Illuminate\Database\Schema\Blueprint;

trait AuditTrailColumns
{
    protected function addAuditTrail(Blueprint $table)
    {
        $table->string('created_by')->nullable();
        $table->dateTime('created_date')->nullable();

        $table->string('lastmodified_by')->nullable();
        $table->dateTime('lastmodified_date')->nullable();

        $table->boolean('is_deleted')->default(false);
        $table->string('deleted_by')->nullable();
        $table->dateTime('deleted_date')->nullable();
    }
}
