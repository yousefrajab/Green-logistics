<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $completedCount = Listing::where('status', 'completed')->count();
        $completeCount = Listing::where('status', 'completed')->sum('quantity');
        $activeCount = Listing::whereIn('status', ['reserved', 'picked_up'])->count();
        $totalCount = $completedCount + $activeCount;

        $fulfillmentRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;

        $dashoffset = 376.8 - (376.8 * $fulfillmentRate / 100);

        $weeklyStats = [
            'الأحد' => 0,
            'الإثنين' => 0,
            'الثلاثاء' => 0,
            'الأربعاء' => 0,
            'الخميس' => 0,
            'الجمعة' => 0,
            'السبت' => 0,
        ];

        $completedListings = Listing::where('status', 'completed')
            ->where('updated_at', '>=', Carbon::now()->subDays(7))
            ->get();

        $dayMapping = [
            0 => 'الأحد',
            1 => 'الإثنين',
            2 => 'الثلاثاء',
            3 => 'الأربعاء',
            4 => 'الخميس',
            5 => 'الجمعة',
            6 => 'السبت',
        ];

        foreach ($completedListings as $listing) {
            $dayOfWeek = $listing->updated_at->dayOfWeek;
            $arabicDay = $dayMapping[$dayOfWeek];
            $weeklyStats[$arabicDay]++;
        }

        $maxCount = max(array_values($weeklyStats)) ?: 1;
        $weeklyHeights = [];
        foreach ($weeklyStats as $day => $count) {
            $weeklyHeights[$day] = round(($count / $maxCount) * 100);
        }

        return view('dashboard', compact(
            'completedCount',
            'activeCount',
            'fulfillmentRate',
            'dashoffset',
            'weeklyStats',
            'weeklyHeights',
            'completeCount'
        ));
    }
}

