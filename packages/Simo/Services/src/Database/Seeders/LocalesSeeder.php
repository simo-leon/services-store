<?php

namespace Simo\Services\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocalesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['ar', 'en'] as $code) {
            DB::table('locales')->updateOrInsert(
                ['code' => $code],
                [
                    'name' => $code === 'ar' ? 'Arabic' : 'English',
                    'direction' => $code === 'ar' ? 'rtl' : 'ltr',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $channelId = DB::table('channels')->value('id');

        if ($channelId) {
            foreach (['ar', 'en'] as $code) {
                $localeId = DB::table('locales')->where('code', $code)->value('id');

                DB::table('channel_locales')->updateOrInsert(
                    ['channel_id' => $channelId, 'locale_id' => $localeId]
                );
            }
        }
    }
}
