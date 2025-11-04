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
        Schema::create('footers', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('title', 100)->nullable();
            $table->text('description')->nullable();
            
            $table->string('facebook', 255)->nullable();
            $table->string('whatsapp', 255)->nullable();
            $table->string('twitter', 255)->nullable();
            $table->string('youtube', 255)->nullable();
            $table->string('instagram', 255)->nullable();

            $table->string('phone1', 20)->nullable();
            $table->string('phone2', 20)->nullable();
            $table->string('location', 255)->nullable();
            $table->string('email', 100)->nullable()->unique();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footers');
    }
};
