<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('tag', 60)->default('Plan');
            $table->decimal('price_usd', 10, 2)->nullable();
            $table->string('price_label', 60)->default('A medida');
            $table->text('description');
            $table->json('features');
            $table->string('cta_text', 80)->default('Solicitar plan');
            $table->string('wa_text', 300)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_plans');
    }
};
