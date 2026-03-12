<?php

// All application routes are in routes/api.php (prefixed /api)
// This web route simply confirms the API is running.
Route::get('/', function () {
    return response()->json(['status' => 'LocalMind API is running']);
});

