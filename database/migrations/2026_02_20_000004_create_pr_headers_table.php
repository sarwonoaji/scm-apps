<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pr_headers', function (Blueprint $table) {
            $table->id();
            $table->string('pr_no')->unique();
            $table->date('date')->nullable();
            $table->date('request_date')->nullable();

            $table->unsignedBigInteger('division_id')->nullable();
            $table->string('division_name')->nullable();

            $table->unsignedBigInteger('category_id')->nullable();
            $table->string('category_name')->nullable();

            $table->text('remark')->nullable();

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

    public function down(): void
    {
        Schema::dropIfExists('pr_headers');
    }
};
