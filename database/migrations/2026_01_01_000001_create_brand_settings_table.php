<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brand_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name')->default('Tu Marca Dev');
            $table->string('location_badge')->default('Desarrollo de Software · Venezuela');
            $table->string('hero_title')->default('Soluciones digitales y sistemas a la medida para hacer crecer tu negocio.');
            $table->text('hero_subtitle')->nullable();
            $table->string('email')->default('contacto@tumarca.com');
            $table->string('phone')->default('+58 412 000 0000');
            $table->string('github_url')->default('https://github.com/tu-usuario');
            $table->string('footer_note')->default('Hecho en Venezuela');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brand_settings');
    }
};
