<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->renameColumn('nama_supplier', 'nama');
            $table->renameColumn('alamat_supplier', 'alamat');
            $table->renameColumn('pic_supplier', 'pic');
            $table->dropColumn(['created_date', 'updated_date', 'deleted_by', 'deleted_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->renameColumn('nama', 'nama_supplier');
            $table->renameColumn('alamat', 'alamat_supplier');
            $table->renameColumn('pic', 'pic_supplier');
            $table->date('created_date')->nullable();
            $table->date('updated_date')->nullable();
            $table->string('deleted_by')->nullable();
            $table->date('deleted_date')->nullable();
        });
    }
};
