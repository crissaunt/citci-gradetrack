<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Reserved for future REST API endpoints. Currently, the app is
| session-based and uses the web routes exclusively.
*/

Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'app' => config('app.name')]);
});
