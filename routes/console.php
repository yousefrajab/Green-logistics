<?php

use Illuminate\Support\Facades\Schedule;
use App\Models\Listing;
use Carbon\Carbon;

Schedule::call(function () {
    $expiredCount = Listing::where('status', 'available')
        ->where('expiry_time', '<', Carbon::now())
        ->update(['status' => 'expired']);

    if ($expiredCount > 0) {
        logger()->info("Joud Scheduler: Auto-expired {$expiredCount} food listings successfully.");
    }
})->everyMinute();
