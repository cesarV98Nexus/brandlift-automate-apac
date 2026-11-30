<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Brandlift\BrandliftStudyController;
use App\Http\Controllers\Brandlift\Cm360CatalogController;
use App\Http\Controllers\Brandlift\Cm360PublicationController;
use App\Http\Controllers\Brandlift\PublicPreviewController;
use App\Http\Controllers\Brandlift\StudyCreativeController;
use App\Http\Controllers\Brandlift\StudyPackageController;
use App\Http\Controllers\Brandlift\StudySheetController;
use App\Http\Controllers\Brandlift\StudyTagController;
use App\Http\Controllers\Brandlift\SurveyResponseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

// Autenticación por Magic Link y Token Directo
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'sendMagicLink'])->name('login.send');
Route::get('/login/token/{token}', [AuthController::class, 'loginWithToken'])->name('login.token');
Route::get('/magic-login/{user}', [AuthController::class, 'loginWithMagicLink'])->name('magic.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Público para que el login también pueda cambiar idioma
Route::post('/user/switch-locale', [AuthController::class, 'switchLocale'])->name('user.switch-locale');

// Rutas Públicas de API
// API: Receive answers from creatives (Bypasses CSRF because it's called from an external iframe)
Route::post('/api/brandlift/submit', [SurveyResponseController::class, 'submitResponse'])
    ->withoutMiddleware([VerifyCsrfToken::class])
    ->name('brandlift.submit');

// Vista Previa Pública (Simulador Web Responsive para compartir)
Route::get('/preview/{study}', [PublicPreviewController::class, 'publicPreview'])->name('brandlift.public-preview');
Route::get('/preview/{study}/creative/{creativeId?}', [PublicPreviewController::class, 'publicCreativeHtml'])->name('brandlift.public-creative-html');

// Rutas Protegidas por Autenticación
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Cambiar mercado activo en sesión
    Route::post('/user/switch-market', [AuthController::class, 'switchMarket'])->name('user.switch-market');

    // Brandlift Creator
    Route::get('/brandlift', [BrandliftStudyController::class, 'index'])->name('brandlift');

    // Reportes & Analítica
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

    // Gestión de Usuarios (Solo Admin)
    Route::middleware(AdminMiddleware::class)->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/regenerate-token', [UserController::class, 'regenerateToken'])->name('users.regenerate-token');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    // API Privadas de Brandlift
    Route::post('/api/brandlift/store', [BrandliftStudyController::class, 'store']);
    Route::post('/api/brandlift/store-tags', [StudyTagController::class, 'storeTags']);
    Route::post('/api/brandlift/update-creatives', [StudyCreativeController::class, 'updateCreatives']);
    Route::post('/api/brandlift/{study}/send-tags', [StudyTagController::class, 'sendTagsEmail'])->name('brandlift.send-tags');

    Route::post('/api/brandlift/push-to-cm360', [Cm360PublicationController::class, 'pushToCM360']);
    Route::post('/api/brandlift/automate-sheet', [StudySheetController::class, 'automateSheet']);
    Route::post('/api/brandlift/{study}/retry-sync', [Cm360PublicationController::class, 'retrySync'])->name('brandlift.retry-sync');
    Route::post('/api/brandlift/{study}/link-sheet', [StudySheetController::class, 'linkSheet'])->name('brandlift.link-sheet');
    Route::post('/api/brandlift/{study}/finalize-zip', [StudyPackageController::class, 'finalize'])->name('brandlift.finalize-zip');
    Route::get('/api/brandlift/{study}/zip', [StudyPackageController::class, 'download'])->name('brandlift.download-zip');

    Route::get('/api/brandlift/history', [DashboardController::class, 'apiList']);
    Route::get('/api/brandlift/history/{study}', [DashboardController::class, 'show']);
    Route::get('/api/brandlift/history/{study}/assignable-users', [DashboardController::class, 'assignableUsers']);
    Route::post('/api/brandlift/history/{study}/assign-users', [DashboardController::class, 'assignUsers']);
    Route::delete('/api/brandlift/history/{study}', [DashboardController::class, 'destroy']);
    Route::post('/api/brandlift/history/{study}/remove-click', [DashboardController::class, 'removeClickEvent']);
    Route::post('/api/brandlift/history/{study}/toggle-status', [DashboardController::class, 'toggleStatus']);

    // API Privadas de CM360
    Route::get('/api/cm360/profiles', [Cm360CatalogController::class, 'profiles']);
    Route::get('/api/cm360/advertisers/{profileId}', [Cm360CatalogController::class, 'advertisers']);
    Route::get('/api/cm360/sites/{profileId}', [Cm360CatalogController::class, 'sites']);
});
