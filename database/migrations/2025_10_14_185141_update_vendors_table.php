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
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('national_id', 20)->nullable()->unique();
            $table->string('business_name')->nullable()->unique();
            $table->string('profile_image')->nullable();
            $table->string('business_type')->nullable();
            $table->string('business_category')->nullable();
            $table->string('bank_account')->nullable();
            $table->string('payment_method')->nullable();
            $table->boolean('is_blocked')->default(1)->comment('0=blocked, 1=active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn([
                'national_id',
                'business_name',
                'profile_image',
                'business_type',
                'business_category',
                'bank_account',
                'payment_method',
                'is_blocked',
            ]);
        });
    }
};
