<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simo_service_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('service_id')->nullable()->constrained('simo_services')->nullOnDelete();
            $table->string('service_label');
            $table->string('customer_name');
            $table->string('phone', 32);
            $table->string('city', 64);
            $table->date('service_date');
            $table->string('time_slot', 16);
            $table->text('notes')->nullable();
            $table->string('status', 16)->default('new');
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index('service_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simo_service_reservations');
    }
};
