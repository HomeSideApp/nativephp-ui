<?php

use Illuminate\Support\Facades\Route;

// The gallery is a native app: every screen lives in routes/mobile.php and is
// rendered by EDGE. This web route only answers local health checks.
Route::get('/', fn () => response('HomeSide UI gallery: native screens only. See routes/mobile.php.'));
