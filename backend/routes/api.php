<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SubscriberController;

Route::get('/subscribers', [SubscriberController::class, 'index']);
Route::post('/subscribers', [SubscriberController::class, 'store']);
Route::post('/send-mails', function () {
    \App\Jobs\SendWelcomeEmail::dispatch();
    return response()->json(['message' => 'Correos en cola']);
});