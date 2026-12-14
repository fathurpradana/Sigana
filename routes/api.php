<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    DB::select('select 1');

    return response()->json([
        'status' => 'ok',
        'database' => 'connected',
    ]);
});

Route::get('/user', function () {
    return response()->json([
        'message' => 'Autentikasi API mobile (Laravel Sanctum) belum diaktifkan. Lihat MOBILE_API_CONTRACT.md.',
    ], 501);
});
