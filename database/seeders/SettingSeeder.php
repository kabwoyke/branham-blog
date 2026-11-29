<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public const ABOUT_CONTENT = "I began my Bachelors in civil engineering after high school, eventually discovered that it wasn't the direction I wanted to pursue. I found a different path through business analysis, independent learning, and my growing interest in how the world works.\n\n"
        ."Today, I'm a business analyst, social researcher, writer and entrepreneur. I'm also building Narris International, a global brand consultancy through which I want to turn informed perspectives into meaningful work for businesses and organizations.\n\n"
        ."But my curiosity extends far beyond branding. The future is largely unpredictable, almost painfully so, but there's real value in anticipating for it.\n\n"
        .'This website is a home for all of it.';

    public const NARRIS_URL = 'https://narrisinternational.com';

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
