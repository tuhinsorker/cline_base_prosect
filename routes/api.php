<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Loaded by RouteServiceProvider under the "api" prefix and middleware group.
| Put versioned app endpoints under /api/v1, with controllers in
| app/Http/Controllers/Api/V1. The "api" guard is JWT:
| Authorization: Bearer <access_token>
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
