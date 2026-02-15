<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    

    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->unsignedBigInteger('created_by')->nullable();
        $table->dateTime('created_date')->nullable();

        $table->unsignedBigInteger('lastmodified_by')->nullable();
        $table->dateTime('lastmodified_date')->nullable();

        $table->boolean('is_deleted')->default(false);
        $table->unsignedBigInteger('deleted_by')->nullable();
        $table->dateTime('deleted_date')->nullable();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
