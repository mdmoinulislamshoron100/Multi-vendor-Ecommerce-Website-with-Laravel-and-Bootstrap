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
        Schema::table('orderitems', function (Blueprint $table) {
            $table->decimal('commission_rate', 5, 2)->unsigned()->default(0);
            $table->decimal('commission_amount', 10, 2)->unsigned()->default(0);
            $table->decimal('vendor_earning', 10, 2)->unsigned()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orderitems', function (Blueprint $table) {
            $table->dropColumn(['commission_rate', 'commission_amount', 'vendor_earning']);
        });
    }
};
