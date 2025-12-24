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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('nama_supplier');
            $table->text('alamat_supplier');
            $table->string('pic_supplier');
            $table->boolean('status_aktif')->default(true);
            $table->string('created_by')->nullable();
            $table->date('created_date')->nullable();
            $table->string('updated_by')->nullable();
            $table->date('updated_date')->nullable();
             $table->string('deleted_by')->nullable();
            $table->date('deleted_date')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
