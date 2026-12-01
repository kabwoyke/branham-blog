<?php

namespace App\Models;

use App\Models\Concerns\TracksLiveUpdates;
use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory, TracksLiveUpdates;

    /** Shown on the About page until the author saves their own text. */
    public const DEFAULT_ABOUT_CONTENT = "I began my Bachelors in civil engineering after high school, eventually discovered that it wasn't the direction I wanted to pursue. I found a different path through business analysis, independent learning, and my growing interest in how the world works.\n\n"
        ."Today, I'm a business analyst, social researcher, writer and entrepreneur. I'm also building Narris International, a global brand consultancy through which I want to turn informed perspectives into meaningful work for businesses and organizations.\n\n"
        ."But my curiosity extends far beyond branding. The future is largely unpredictable, almost painfully so, but there's real value in anticipating for it.\n\n"
        .'This website is a home for all of it.';

    public const DEFAULT_NARRIS_URL = 'https://narrisinternational.com';

    private const CACHE_KEY = 'site-settings';

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    /**
     * @return array<string, string|null>
     */
    public static function allSettings(): array
    {
        return Cache::rememberForever(
            self::CACHE_KEY,
            fn (): array => static::query()->pluck('value', 'key')->all()
        );
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::allSettings()[$key] ?? $default;
    }

    public static function set(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }
}
