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
        // ✅ Add shipping_charge column if not exists
        Schema::table('vendors', function (Blueprint $table) {
            if (!Schema::hasColumn('vendors', 'shipping_charge')) {
                $table->decimal('shipping_charge', 10, 2)->default(0)->after('payment_method');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ✅ Remove column on rollback
        Schema::table('vendors', function (Blueprint $table) {
            if (Schema::hasColumn('vendors', 'shipping_charge')) {
                $table->dropColumn('shipping_charge');
            }
        });
    }
};
