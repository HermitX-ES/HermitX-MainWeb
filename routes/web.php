<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// ── Redirect raíz detectando idioma del navegador ────────────
Route::get('/', function (\Illuminate\Http\Request $request) {
    // Si el usuario ya eligió idioma, respetarlo
    $saved = $request->cookie('locale_pref');
    if (in_array($saved, ['es', 'en'])) {
        return redirect('/' . $saved);
    }

    // Primera visita: detectar idioma del navegador
    $preferred = $request->getPreferredLanguage(['es', 'en']);
    return redirect('/' . ($preferred === 'es' ? 'es' : 'en'));
});

// ── Rutas con prefijo de locale: /es/* y /en/* ───────────────
Route::prefix('{locale}')
    ->where(['locale' => 'es|en'])
    ->middleware(SetLocale::class)
    ->group(function () {

        // Home
        Route::get('/', [HomeController::class, 'index'])
            ->name('home');

        // Productos
        Route::get('/productos',          [ProductController::class, 'index'])->name('products.index');
        Route::get('/productos/{slug}',   [ProductController::class, 'show'])->name('products.show');
	Route::get('/productos/{slug}/docs', [ProductController::class, 'docs'])->name('products.docs');
        Route::get('/learn', [ProductController::class, 'learnIndex'])->name('learn.index');

        // Portfolio
        Route::get('/portfolio',          [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::get('/portfolio/{slug}',   [PortfolioController::class, 'show'])->name('portfolio.show');

        // Blog
        Route::get('/blog',               [BlogController::class, 'index'])->name('blog.index');
        Route::get('/blog/{slug}',        [BlogController::class, 'show'])->name('blog.show');

        // Contacto
        Route::get('/contacto',  [ContactController::class, 'index'])->name('contact.index');
        Route::post('/contacto', [ContactController::class, 'send'])->name('contact.send')
            ->middleware('throttle:5,60');

        // Servicios (página estática por ahora)
        Route::view('/servicios', 'pages.services.index')->name('services.index');

        // Sobre nosotros
        Route::view('/sobre-nosotros', 'pages.about.index')->name('about.index');

        // Política de privacidad / cookies (redirige a contacto hasta tener página propia)
        Route::get('/privacidad', fn() => redirect()->route('contact.index', app()->getLocale()))
            ->name('privacy');
    });
