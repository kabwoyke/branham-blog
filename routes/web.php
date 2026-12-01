<?php

use App\Http\Controllers\Admin\LogoutController;
use App\Http\Controllers\Admin\SubscriberExportController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Livewire\Admin\Articles\Form as ArticleForm;
use App\Livewire\Admin\Articles\Index as ArticleIndex;
use App\Livewire\Admin\Categories\Index as CategoryIndex;
use App\Livewire\Admin\Comments\Index as CommentIndex;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Login;
use App\Livewire\Admin\Messages\Index as MessageIndex;
use App\Livewire\Admin\Password;
use App\Livewire\Admin\Settings;
use App\Livewire\Admin\Subscribers\Index as SubscriberIndex;
use App\Livewire\Articles\Browse;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/articles', Browse::class)->name('articles.index');
Route::get('/featured', [ArticleController::class, 'featured'])->name('articles.featured');
Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/category/{category:slug}', Browse::class)->name('categories.show');
Route::get('/feed', FeedController::class)->name('feed');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::prefix('newsletter')->name('newsletter.')->group(function () {
    Route::get('confirm/{subscriber}', [NewsletterController::class, 'confirm'])->middleware('signed')->name('confirm');
    Route::get('unsubscribe/{token}', [NewsletterController::class, 'showUnsubscribe'])->name('unsubscribe');
    Route::post('unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])->name('unsubscribe.destroy');
});



Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', Login::class)->middleware('guest')->name('login');

    Route::middleware(['auth', 'can:access-admin'])->group(function () {
        Route::post('logout', LogoutController::class)->name('logout');
        Route::get('/', Dashboard::class)->name('dashboard');

        Route::get('articles', ArticleIndex::class)->name('articles.index');
        Route::get('articles/create', ArticleForm::class)->name('articles.create');
        Route::get('articles/{article:id}/edit', ArticleForm::class)->name('articles.edit');

        Route::get('categories', CategoryIndex::class)->name('categories.index');
        Route::get('subscribers', SubscriberIndex::class)->name('subscribers.index');
        Route::get('subscribers/export', SubscriberExportController::class)->name('subscribers.export');
        Route::get('messages', MessageIndex::class)->name('messages.index');
        Route::get('comments', CommentIndex::class)->name('comments.index');
        Route::get('settings', Settings::class)->name('settings');
        Route::get('password', Password::class)->name('password');
    });
});
