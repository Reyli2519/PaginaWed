<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('sender_email', 150)->nullable()->after('sender_name');
            $table->string('country_code', 10)->nullable()->after('sender_email');
            $table->string('sender_phone', 30)->nullable()->after('country_code');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn(['sender_email', 'country_code', 'sender_phone']);
        });
    }
};
