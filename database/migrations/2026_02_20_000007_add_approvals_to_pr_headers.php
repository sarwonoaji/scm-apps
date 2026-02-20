<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->boolean('isapprovedsupervisor')->default(false)->after('is_posted');
            $table->unsignedBigInteger('approvedsupervisor_by')->nullable()->after('isapprovedsupervisor');
            $table->timestamp('approvedsupervisor_date')->nullable()->after('approvedsupervisor_by');

            $table->boolean('isapprovedpurchasing')->default(false)->after('approvedsupervisor_date');
            $table->unsignedBigInteger('approvedpurchasing_by')->nullable()->after('isapprovedpurchasing');
            $table->timestamp('approvedpurchasing_date')->nullable()->after('approvedpurchasing_by');
        });
    }

    public function down()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->dropColumn([
                'isapprovedsupervisor', 'approvedsupervisor_by', 'approvedsupervisor_date',
                'isapprovedpurchasing', 'approvedpurchasing_by', 'approvedpurchasing_date'
            ]);
        });
    }
};
