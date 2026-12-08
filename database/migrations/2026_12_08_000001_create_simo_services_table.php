<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simo_services', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('category', 32);
            $table->string('slug')->unique();
            $table->unsignedInteger('price_from')->nullable();
            $table->string('unit', 16)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('name');
            $table->json('description');
            $table->json('note')->nullable();
            $table->timestamps();

            $table->index(['category', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simo_services');
    }
};
