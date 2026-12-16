<?php

use App\NativeComponents\Gallery;
use App\NativeComponents\TokensScreen;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Gallery native screens
|--------------------------------------------------------------------------
|
| Loaded automatically by NativePHP from routes/mobile.php. Fixtures are
| deterministic and local: the gallery must work in airplane mode.
|
*/

Route::native('/gallery', Gallery::class)->name('gallery');
Route::native('/gallery/tokens', TokensScreen::class)->name('gallery.tokens');
