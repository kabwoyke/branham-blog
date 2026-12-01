<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Setting;
use App\Support\Markdown;
use App\Support\SocialLinks;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        $hasPublishedStory = Article::published()->where('slug', Article::STORY_SLUG)->exists();

        return view('about', [
            'content' => Markdown::toHtml(Setting::get('about_content') ?: Setting::DEFAULT_ABOUT_CONTENT),
            'tagline' => Setting::get('tagline'),
            'storyUrl' => $hasPublishedStory ? route('articles.show', Article::STORY_SLUG) : null,
            'narrisUrl' => Setting::get('narris_url', Setting::DEFAULT_NARRIS_URL) ?: null,
        ]);
    }

    public function contact(): View
    {
        $phone = Setting::get('contact_phone');
        $hasCountryCode = $phone !== null && str_starts_with(trim($phone), '+');

        return view('contact', [
            'email' => Setting::get('contact_email'),
            'phone' => $phone,
            'whatsappUrl' => $hasCountryCode ? 'https://wa.me/'.preg_replace('/\D/', '', $phone) : null,
            'socialLinks' => SocialLinks::filled(),
        ]);
    }
}
