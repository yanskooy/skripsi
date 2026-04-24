<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| API routes are currently not used in this application.
| All routes are handled via web.php for Blade-based application.
|
*/

Route::get('/api/health', function () {
    return response()->json(['status' => 'ok']);
});
