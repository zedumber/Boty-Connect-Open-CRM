<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boty_connect_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('mode', 20)->default('fake');
            $table->string('base_url')->default('https://api.botyconnect.com/api/v1/botyconnect');
            $table->text('api_key')->nullable();
            $table->text('webhook_secret')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boty_connect_settings');
    }
};
