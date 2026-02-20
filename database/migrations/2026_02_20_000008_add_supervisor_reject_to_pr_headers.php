<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->unsignedBigInteger('supervisor_rejected_by')->nullable()->after('approvedsupervisor_date');
            $table->timestamp('supervisor_rejected_date')->nullable()->after('supervisor_rejected_by');
        });
    }

    public function down()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->dropColumn(['supervisor_rejected_by', 'supervisor_rejected_date']);
        });
    }
};
