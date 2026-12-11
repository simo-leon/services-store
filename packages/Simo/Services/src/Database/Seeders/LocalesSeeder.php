<?php

namespace Simo\Services\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LocalesSeeder extends Seeder
{
    public function run(): void
    {
        $locales = [
            'fr' => ['name' => 'Français', 'direction' => 'ltr'],
            'ar' => ['name' => 'Arabic', 'direction' => 'rtl'],
            'en' => ['name' => 'English', 'direction' => 'ltr'],
        ];

        foreach ($locales as $code => $meta) {
            DB::table('locales')->updateOrInsert(
                ['code' => $code],
                [
                    'name' => $meta['name'],
                    'direction' => $meta['direction'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        $channelId = DB::table('channels')->value('id');

        if ($channelId) {
            foreach (array_keys($locales) as $code) {
                $localeId = DB::table('locales')->where('code', $code)->value('id');

                DB::table('channel_locales')->updateOrInsert(
                    ['channel_id' => $channelId, 'locale_id' => $localeId]
                );
            }
        }
    }
}
