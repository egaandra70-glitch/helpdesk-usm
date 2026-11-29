<?php

use App\Http\Controllers\Api\TicketApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/health', fn () => response()->json([
        'service' => 'Helpdesk TI Kampus FTIK USM API',
        'status'  => 'ok',
        'time'    => now()->toIso8601String(),
    ]));

    Route::apiResource('tickets', TicketApiController::class)->names('api.tickets');
});
