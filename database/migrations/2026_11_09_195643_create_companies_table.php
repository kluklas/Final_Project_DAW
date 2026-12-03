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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('cif');
            $table->string('name');
            $table->string('slug');
            $table->string('email')->unique();
            $table->string('phone')->unique();
            $table->string('website');
            $table->string('logo_url');
            $table->integer('advance_booking_days');
            $table->integer('cancellation_notice_hours');
            $table->integer('rescheduling_notice_hours');
            $table->enum('payment_type', ['manual', 'bank'])->default('manual');
            $table->string('address')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->boolean('requires_confirmation')->default(false);
            $table->boolean('allow_recurring')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
