<?php

use App\Http\Controllers\ShortLinkController;
use App\Models\ShortLink;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/{code}', [ShortLinkController::class, 'redirect'])
    ->where('code', ShortLink::CODE_PATTERN);
