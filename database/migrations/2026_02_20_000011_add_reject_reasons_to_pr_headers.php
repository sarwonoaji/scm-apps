<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->text('supervisor_reject_reason')->nullable()->after('supervisor_rejected_by_name');
            $table->text('purchasing_reject_reason')->nullable()->after('purchasing_rejected_by_name');
        });
    }

    public function down()
    {
        Schema::table('pr_headers', function (Blueprint $table) {
            $table->dropColumn(['supervisor_reject_reason','purchasing_reject_reason']);
        });
    }
};
