<?php

use App\Http\Controllers\EventController;
use App\Http\Controllers\ExclusionController;
use App\Http\Controllers\GuideController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ParticipantSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SecretRevealController;
use App\Http\Middleware\HandleInertiaRequests;
use App\Services\GuideService;
use App\Services\ParticipantSessionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Landing page
Route::get('/', function (Request $request, ParticipantSessionService $sessionService) {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'activeParticipations' => $sessionService->getActiveParticipations($request),
    ]);
})->name('home');

// Interactive Simulation / Live Demo (No login and no database required)
Route::get('/simulacao', function () {
    return Inertia::render('Simulation/Index');
})->name('simulation');

// Participant Session Management (No login required)
Route::post('/participante/sair', [ParticipantSessionController::class, 'forget'])->name('participant.session.forget');

// Central de Guias e Dicas (Blog de SEO)
Route::get('/guias', [GuideController::class, 'index'])->name('guides.index');
Route::get('/guias/{slug}', [GuideController::class, 'show'])->name('guides.show');
Route::redirect('/dicas', '/guias');

// Institutional & Legal Pages (LGPD & AdSense compliance)
Route::get('/politica-de-privacidade', function () {
    return Inertia::render('Legal/PrivacyPolicy');
})->name('privacy');

Route::get('/termos-de-uso', function () {
    return Inertia::render('Legal/TermsOfService');
})->name('terms');

// Lightweight version check endpoint for real-time client PWA updates
Route::get('/api/app-version', function () {
    return response()->json([
        'version' => HandleInertiaRequests::currentVersion(),
        'timestamp' => time(),
    ])->header('Cache-Control', 'no-cache, no-store, must-revalidate, max-age=0');
})->name('api.app-version');

// Google AdSense ads.txt verification
Route::get('/ads.txt', function () {
    $adsTxt = public_path('ads.txt');
    if (file_exists($adsTxt) && ! empty(trim(file_get_contents($adsTxt)))) {
        return response(file_get_contents($adsTxt), 200, ['Content-Type' => 'text/plain']);
    }

    $pubId = env('GOOGLE_ADSENSE_PUB_ID') ?: env('VITE_GOOGLE_ADSENSE_ID');
    if (! empty($pubId)) {
        $cleanPub = str_replace('ca-', '', $pubId);

        return response("google.com, {$cleanPub}, DIRECT, f08c47fec0942fa0\n", 200, ['Content-Type' => 'text/plain']);
    }

    return response("# ads.txt - GiftMatch\n", 200, ['Content-Type' => 'text/plain']);
});

// Search Engine XML Sitemap (Dynamic with Guides)
Route::get('/sitemap.xml', function (GuideService $guideService) {
    $baseUrl = (app()->isProduction() || empty(config('app.url')) || str_contains(config('app.url'), 'localhost'))
        ? 'https://giftmatch.online'
        : rtrim(config('app.url'), '/');

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Core Pages
    $corePages = [
        ['loc' => $baseUrl.'/', 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => date('Y-m-d')],
        ['loc' => $baseUrl.'/guias', 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => date('Y-m-d')],
        ['loc' => $baseUrl.'/simulacao', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => '2026-12-01'],
        ['loc' => $baseUrl.'/register', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => '2026-10-23'],
        ['loc' => $baseUrl.'/login', 'priority' => '0.4', 'changefreq' => 'monthly', 'lastmod' => '2026-10-23'],
        ['loc' => $baseUrl.'/termos-de-uso', 'priority' => '0.5', 'changefreq' => 'monthly', 'lastmod' => '2026-10-23'],
        ['loc' => $baseUrl.'/politica-de-privacidade', 'priority' => '0.5', 'changefreq' => 'monthly', 'lastmod' => '2026-10-23'],
    ];

    foreach ($corePages as $page) {
        $xml .= '<url>';
        $xml .= '<loc>'.htmlspecialchars($page['loc']).'</loc>';
        $xml .= '<lastmod>'.$page['lastmod'].'</lastmod>';
        $xml .= '<changefreq>'.$page['changefreq'].'</changefreq>';
        $xml .= '<priority>'.$page['priority'].'</priority>';
        $xml .= '</url>';
    }

    // Guides & Articles
    foreach ($guideService->getAll() as $guide) {
        $xml .= '<url>';
        $xml .= '<loc>'.htmlspecialchars($baseUrl.'/guias/'.$guide['slug']).'</loc>';
        $xml .= '<lastmod>'.$guide['updated_at'].'</lastmod>';
        $xml .= '<changefreq>weekly</changefreq>';
        $xml .= '<priority>0.8</priority>';
        $xml .= '</url>';
    }

    $xml .= '</urlset>';

    return response($xml, 200, [
        'Content-Type' => 'application/xml; charset=utf-8',
    ]);
});

// PWA Service Worker & Manifest fallback for serverless runtimes
Route::get('/sw.js', function () {
    $swPath = public_path('sw.js');
    if (file_exists($swPath)) {
        return response(file_get_contents($swPath), 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    return response('// sw not found', 404, ['Content-Type' => 'application/javascript']);
});

Route::get('/manifest.webmanifest', function () {
    $manifestPath = public_path('manifest.webmanifest');
    if (file_exists($manifestPath)) {
        return response(file_get_contents($manifestPath), 200, [
            'Content-Type' => 'application/manifest+json; charset=utf-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    return response('{}', 404, ['Content-Type' => 'application/json']);
});

// Public Invite Routes (No login required)
Route::get('/convite/{code}', [InviteController::class, 'show'])->name('invite.show');
Route::post('/convite/{code}', [InviteController::class, 'join'])->name('invite.join');

// Public Secret Magic Link Routes (No login required)
Route::get('/amigo/{token}', [SecretRevealController::class, 'show'])->name('secret.show');
Route::post('/amigo/{token}/reveal', [SecretRevealController::class, 'reveal'])->name('secret.reveal');
Route::put('/amigo/{token}/wishlist', [SecretRevealController::class, 'updateWishlist'])->name('secret.wishlist.update');
Route::post('/amigo/{token}/push-subscription', [SecretRevealController::class, 'storePushSubscription'])->name('secret.push-subscription.store');
Route::delete('/amigo/{token}/push-subscription', [SecretRevealController::class, 'destroyPushSubscription'])->name('secret.push-subscription.destroy');
Route::post('/amigo/{token}/perguntar', [SecretRevealController::class, 'sendSecretMessage'])->name('secret.ask');
Route::post('/amigo/{token}/responder/{message}', [SecretRevealController::class, 'answerSecretMessage'])->name('secret.answer');

// Protected Organizer Routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [EventController::class, 'index'])->name('dashboard');

    // Event Management
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

    // Draw Actions
    Route::post('/events/{event}/draw', [EventController::class, 'draw'])->name('events.draw');
    Route::post('/events/{event}/reset-draw', [EventController::class, 'resetDraw'])->name('events.reset-draw');

    // Participant Manual Management
    Route::post('/events/{event}/participants', [ParticipantController::class, 'store'])->name('events.participants.store');
    Route::delete('/events/{event}/participants/{participant}', [ParticipantController::class, 'destroy'])->name('events.participants.destroy');

    // Exclusions / Restrictions
    Route::post('/events/{event}/exclusions', [ExclusionController::class, 'store'])->name('events.exclusions.store');
    Route::delete('/events/{event}/exclusions/{exclusion}', [ExclusionController::class, 'destroy'])->name('events.exclusions.destroy');

    // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
