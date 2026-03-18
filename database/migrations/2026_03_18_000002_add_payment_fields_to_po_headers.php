<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('po_headers', function (Blueprint $table) {
            $table->string('shipping_bearer')->nullable()->after('remark'); // 'penjual' or 'pembeli'
            $table->string('payment_type')->nullable()->after('shipping_bearer'); // 'cash', 'T/T BEFORE', 'T/T AFTER'
            $table->string('payment_term')->nullable()->after('payment_type'); // tempo pembayaran (if T/T AFTER)
        });
    }

    public function down(): void
    {
        Schema::table('po_headers', function (Blueprint $table) {
            $table->dropColumn(['shipping_bearer','payment_type','payment_term']);
        });
    }
};
