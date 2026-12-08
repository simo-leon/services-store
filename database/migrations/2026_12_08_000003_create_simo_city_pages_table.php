<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simo_city_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->json('name');
            $table->unsignedInteger('travel_fee_min')->default(0);
            $table->unsignedInteger('travel_fee_max')->default(0);
            $table->json('delay');
            $table->json('districts');
            $table->json('intro');
            $table->json('note')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simo_city_pages');
    }
};
