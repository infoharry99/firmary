<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\InsightController as AdminInsightController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InsightsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/practice-automation-audit', [PageController::class, 'audit'])->name('audit');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/pricing', [PageController::class, 'pricing'])->name('pricing');
Route::get('/hours-audit-calculator', [PageController::class, 'hoursAuditCalculator'])->name('calculator');
Route::get('/book-a-discovery-call', [PageController::class, 'discoveryCall'])->name('discovery-call');

Route::get('/insights', [InsightsController::class, 'index'])->name('insights.index');
Route::get('/insights/{slug}', [InsightsController::class, 'show'])->name('insights.show');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/cookie-policy', [PageController::class, 'cookies'])->name('cookies');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/.well-known/llms.txt', [SeoController::class, 'llms'])->name('seo.llms-well-known');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms-full');

Route::get('/migrate', function (Request $request) {
    $expectedKey = env('MIGRATE_KEY');
    if ($expectedKey && $request->query('key') !== $expectedKey) {
        abort(403, 'Invalid migration key.');
    }

    Artisan::call('migrate', ['--force' => true]);
    $output = Artisan::output();

    if ($request->boolean('seed')) {
        Artisan::call('db:seed', ['--force' => true]);
        $output .= "\n".Artisan::output();
    }

    return response()->json([
        'status' => 'ok',
        'output' => trim($output),
    ]);
})
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
    ])
    ->name('migrate');

Route::get('/seed', function (Request $request) {
    $expectedKey = env('MIGRATE_KEY');
    if ($expectedKey && $request->query('key') !== $expectedKey) {
        abort(403, 'Invalid migration key.');
    }

    Artisan::call('db:seed', ['--force' => true]);

    return response()->json([
        'status' => 'ok',
        'output' => trim(Artisan::output()),
    ]);
})
    ->withoutMiddleware([
        StartSession::class,
        ShareErrorsFromSession::class,
        ValidateCsrfToken::class,
    ])
    ->name('seed');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::patch('/enquiries/{enquiry}', [EnquiryController::class, 'update'])->name('enquiries.update');
        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::resource('insights', AdminInsightController::class)->except(['show']);
    });
});
