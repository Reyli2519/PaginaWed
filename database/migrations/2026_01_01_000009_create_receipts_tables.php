<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('digital_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number', 40)->unique();
            $table->string('issuer_name', 120)->default('BitacoraWeb');
            $table->string('customer_name', 120);
            $table->string('customer_email', 150);
            $table->string('customer_phone', 40)->nullable();
            $table->string('currency', 10)->default('USD');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('tax_rate', 5, 2)->default(16.00);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->json('items');
            $table->string('notification_channel', 30)->default('both');
            $table->string('notification_status', 30)->default('enviado');
            $table->json('webhook_payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('digital_receipts');
    }
};
