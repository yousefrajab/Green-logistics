<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\ListingApiController;

Route::middleware('auth:sanctum')->post('/v1/listings', [ListingApiController::class, 'store']);
