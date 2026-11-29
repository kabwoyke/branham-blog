<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Creates the placeholder "My story" article linked from the About page.
 * It is never recreated or overwritten once it exists (even if trashed), so the author's own text is safe.
 */
class MyStorySeeder extends Seeder
{
    public function run(): void
    {
        if (Article::withTrashed()->where('slug', Article::STORY_SLUG)->exists()) {
            return;
        }

        $author = User::where('is_admin', true)->oldest('id')->first();
        $category = Category::where('slug', 'notes-and-observations')->first();

        if (! $author || ! $category) {
            return;
        }

        Article::create([
            'user_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'My story',
            'slug' => Article::STORY_SLUG,
            'excerpt' => 'From civil engineering to business analysis, social research and Narris International. The full story is coming soon.',
            'body' => "I'm still writing this one.\n\nIt is the story of how I left civil engineering, found my way into business analysis and independent learning, and began building Narris International.\n\nCheck back soon.",
            'type' => ArticleType::Blog,
            'status' => ArticleStatus::Published,
            'published_at' => now(),
            'is_featured' => false,
        ]);
    }
}
