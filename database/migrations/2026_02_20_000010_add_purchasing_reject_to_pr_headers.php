<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->unsignedBigInteger('purchasing_rejected_by')->nullable()->after('approvedpurchasing_date');
            $table->timestamp('purchasing_rejected_date')->nullable()->after('purchasing_rejected_by');
            $table->string('purchasing_rejected_by_name')->nullable()->after('purchasing_rejected_date');
        });
    }

    public function down()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->dropColumn(['purchasing_rejected_by','purchasing_rejected_date','purchasing_rejected_by_name']);
        });
    }
};
