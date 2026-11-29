<?php

use App\Models\Setting;
use Database\Seeders\MyStorySeeder;
use Database\Seeders\SettingSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Applies the client's requested content changes (November 2026) to an existing site:
 * the new About page text, the Narris International link and the placeholder "My story" article.
 * On a fresh install the database is still empty here, and the seeders create the same content.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Setting::query()->doesntExist()) {
            return;
        }

        Setting::set('about_content', SettingSeeder::ABOUT_CONTENT);

        if (! Setting::query()->where('key', 'narris_url')->exists()) {
            Setting::set('narris_url', SettingSeeder::NARRIS_URL);
        }

        (new MyStorySeeder)->run();
    }

    public function down(): void
    {
        // Content changes are not rolled back; edit them from the admin instead.
    }
};
