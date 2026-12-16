<?php

use App\NativeComponents\Gallery;
use App\NativeComponents\IconsScreen;
use App\NativeComponents\TokensScreen;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Gallery native screens
|--------------------------------------------------------------------------
|
| Loaded automatically by NativePHP from routes/mobile.php. The root is a
| native route so the app boots straight into EDGE instead of the shell's
| web start URL. Fixtures are deterministic and local: the gallery must
| work in airplane mode.
|
*/

Route::native('/', Gallery::class)->name('home');
Route::native('/gallery', Gallery::class)->name('gallery');
Route::native('/gallery/tokens', TokensScreen::class)->name('gallery.tokens');
Route::native('/gallery/icons', IconsScreen::class)->name('gallery.icons');
