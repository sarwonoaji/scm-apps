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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');

            $table->unsignedBigInteger('unit_id')->nullable();
            $table->string('unit_name')->nullable();

            $table->unsignedBigInteger('currency_id')->nullable();
            $table->string('currency_name')->nullable();
            $table->string('currency_code')->nullable();
            $table->string('currency_symbol')->nullable();
            $table->decimal('currency_rate', 18, 6)->default(1);

            $table->decimal('price', 20, 4)->default(0);

            $table->boolean('active')->default(true);

            $table->string('created_by')->nullable();
            $table->dateTime('created_date')->nullable();

            $table->string('lastmodified_by')->nullable();
            $table->dateTime('lastmodified_date')->nullable();

            $table->boolean('is_deleted')->default(false);
            $table->string('deleted_by')->nullable();
            $table->dateTime('deleted_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
