<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public const ABOUT_CONTENT = Setting::DEFAULT_ABOUT_CONTENT;

    public const NARRIS_URL = Setting::DEFAULT_NARRIS_URL;

    /**
     * Defaults are only written when a key does not exist yet, so re-seeding never overwrites admin edits.
     *
     * @var array<string, string>
     */
    private const DEFAULTS = [
        'site_name' => 'Branham Samwel',
        'tagline' => 'Business analyst and social researcher',
        'contact_email' => 'branham@narrisinternational.com',
        'contact_phone' => '0111429478',
        'linkedin_url' => '',
        'x_url' => '',
        'instagram_url' => '',
        'tiktok_url' => '',
        'facebook_url' => '',
        'about_content' => self::ABOUT_CONTENT,
        'narris_url' => self::NARRIS_URL,
    ];

    public function run(): void
    {
        foreach (self::DEFAULTS as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
