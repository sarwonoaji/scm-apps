<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->string('approvedsupervisor_by_name')->nullable()->after('approvedsupervisor_by');
            $table->string('approvedpurchasing_by_name')->nullable()->after('approvedpurchasing_by');
            $table->string('supervisor_rejected_by_name')->nullable()->after('supervisor_rejected_by');
        });
    }

    public function down()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->dropColumn([
                'approvedsupervisor_by_name', 'approvedpurchasing_by_name', 'supervisor_rejected_by_name'
            ]);
        });
    }
};
