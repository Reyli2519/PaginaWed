<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_services', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 80)->default('General');
            $table->string('specialist_name', 100);
            $table->unsignedSmallInteger('duration_minutes')->default(45);
            $table->decimal('price_usd', 10, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 40)->unique();
            $table->foreignId('booking_service_id')->constrained('booking_services')->cascadeOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 40);
            $table->date('appointment_date');
            $table->string('appointment_time', 10);
            $table->string('status', 30)->default('pendiente');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['appointment_date', 'appointment_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('booking_services');
    }
};
