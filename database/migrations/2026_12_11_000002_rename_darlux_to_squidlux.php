<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("UPDATE core_config SET value = REPLACE(REPLACE(value, 'DarLux', 'Squidlux'), 'darlux-logo', 'squidlux-logo') WHERE value LIKE '%DarLux%' OR value LIKE '%darlux-logo%'");
        DB::statement("UPDATE channel_translations SET name = REPLACE(name, 'DarLux', 'Squidlux'), logo_alt = REPLACE(logo_alt, 'DarLux', 'Squidlux') WHERE name LIKE '%DarLux%' OR logo_alt LIKE '%DarLux%'");
        DB::statement("UPDATE channels SET logo = REPLACE(logo, 'darlux-logo', 'squidlux-logo'), favicon = REPLACE(favicon, 'darlux-logo', 'squidlux-logo') WHERE logo LIKE '%darlux-logo%' OR favicon LIKE '%darlux-logo%'");
    }

    public function down(): void
    {
        DB::statement("UPDATE core_config SET value = REPLACE(REPLACE(value, 'Squidlux', 'DarLux'), 'squidlux-logo', 'darlux-logo') WHERE value LIKE '%Squidlux%' OR value LIKE '%squidlux-logo%'");
        DB::statement("UPDATE channel_translations SET name = REPLACE(name, 'Squidlux', 'DarLux'), logo_alt = REPLACE(logo_alt, 'Squidlux', 'DarLux') WHERE name LIKE '%Squidlux%' OR logo_alt LIKE '%Squidlux%'");
        DB::statement("UPDATE channels SET logo = REPLACE(logo, 'squidlux-logo', 'darlux-logo'), favicon = REPLACE(favicon, 'squidlux-logo', 'darlux-logo') WHERE logo LIKE '%squidlux-logo%' OR favicon LIKE '%squidlux-logo%'");
    }
};
