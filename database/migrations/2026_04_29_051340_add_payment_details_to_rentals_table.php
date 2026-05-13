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
        Schema::table('rentals', function (Blueprint $table) {
            $table->integer('subtotal')->nullable()->after('total_price');
            $table->integer('delivery_fee')->nullable()->after('subtotal');
            $table->integer('tax')->nullable()->after('delivery_fee');
            $table->string('payment_method')->nullable()->after('tax');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'delivery_fee', 'tax', 'payment_method']);
        });
    }
};
