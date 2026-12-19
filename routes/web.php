<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CompetitionApplicationController;
use App\Http\Controllers\DonationNeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\StorySubmissionController;
use App\Http\Controllers\SupporterOfferController;
use App\Http\Controllers\SupporterPresentationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('index');
Route::get('/about', AboutController::class)->name('about');
Route::resource('donation-needs', DonationNeedController::class)->only(['index', 'show']);
Route::get('/news', [NewsController::class, 'index'])->name('news.index');

// Two news addresses still said „fondacija“ after the titles became „Здружение“. The old addresses are shared on social media,
// so they forward to the new ones. They come before the news route, which would otherwise answer them with a 404.
Route::permanentRedirect(
    '/news/fondacijata-adrijan-zivkov-so-veligdenska-akcija-xrana-podaroci-i-poddrska-za-semejstva-vo-potreba',
    '/news/zdruzenieto-adrijan-zivkov-so-veligdenska-akcija-xrana-podaroci-i-poddrska-za-semejstva-vo-potreba',
);
Route::permanentRedirect('/news/so-srce-za-badnik-fondacija-adrijan-zivkov', '/news/so-srce-za-badnik-zdruzenie-adrijan-zivkov');

Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/terms-of-use', [LegalController::class, 'terms'])->name('terms');
Route::get('/privacy-policy', [LegalController::class, 'privacy'])->name('privacy');

Route::resource('story-submissions', StorySubmissionController::class)->only(['create']);

Route::middleware('throttle:4,1')->group(function () {
    Route::resource('story-submissions', StorySubmissionController::class)->only(['store']);
});

// The address is printed on the flyer's QR code. Schools share one connection, so the limit leaves room for a whole class.
Route::get('/natprevar', [CompetitionApplicationController::class, 'create'])->name('competition-applications.create');
Route::post('/natprevar', [CompetitionApplicationController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('competition-applications.store');

// The CDN keeps anything ending in .pdf in the browser for four hours, so the file lives at an address without it.
// The .pdf address is in emails and news texts already sent, so it forwards there.
Route::get('/vo-cest-na-adrijan', SupporterPresentationController::class)->name('supporter-presentation');
Route::redirect('/vo-cest-na-adrijan.pdf', '/vo-cest-na-adrijan');

// Companies and people who want to cover something tell us here; nobody pays through the site.
Route::get('/poddrska', [SupporterOfferController::class, 'create'])->name('supporter-offers.create');
Route::post('/poddrska', [SupporterOfferController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('supporter-offers.store');
