<?php

use App\NativeComponents\AlertsScreen;
use App\NativeComponents\FeedbackScreen;
use App\NativeComponents\FormsScreen;
use App\NativeComponents\FoundationScreen;
use App\NativeComponents\Gallery;
use App\NativeComponents\IconsScreen;
use App\NativeComponents\KitScreen;
use App\NativeComponents\NavigationScreen;
use App\NativeComponents\PerformanceScreen;
use App\NativeComponents\ShoppingScreen;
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
Route::native('/gallery/foundation', FoundationScreen::class)->name('gallery.foundation');
Route::native('/gallery/forms', FormsScreen::class)->name('gallery.forms');
Route::native('/gallery/kit', KitScreen::class)->name('gallery.kit');
Route::native('/gallery/feedback', FeedbackScreen::class)->name('gallery.feedback');
Route::native('/gallery/navigation', NavigationScreen::class)->name('gallery.navigation');
Route::native('/gallery/alerts', AlertsScreen::class)->name('gallery.alerts');
Route::native('/gallery/shopping', ShoppingScreen::class)->name('gallery.shopping');
Route::native('/gallery/performance', PerformanceScreen::class)->name('gallery.performance');
