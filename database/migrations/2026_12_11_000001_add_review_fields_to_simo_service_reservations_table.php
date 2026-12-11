<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('simo_service_reservations', function (Blueprint $table): void {
            $table->unsignedTinyInteger('review_rating')->nullable()->after('admin_note');
            $table->text('review_comment')->nullable()->after('review_rating');
            $table->timestamp('reviewed_at')->nullable()->after('review_comment');
        });
    }

    public function down(): void
    {
        Schema::table('simo_service_reservations', function (Blueprint $table): void {
            $table->dropColumn(['review_rating', 'review_comment', 'reviewed_at']);
        });
    }
};