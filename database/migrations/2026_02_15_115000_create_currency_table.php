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
        Schema::create('Currencies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code');
            $table->string('symbol');
            $table->decimal('rate', 18, 6);
            $table->string('created_by')->nullable();
            $table->dateTime('created_date')->nullable();

            $table->string('lastmodified_by')->nullable();
            $table->dateTime('lastmodified_date')->nullable();

            $table->boolean('is_deleted')->default(false);
            $table->string('deleted_by')->nullable();
            $table->dateTime('deleted_date')->nullable();
                
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('Currencies');
    }
};
