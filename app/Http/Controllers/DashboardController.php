<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * عرض لوحة التحكم الرئيسية بالإحصائيات الحقيقية والديناميكية
     */
    public function index()
    {
        // حساب أرقام الوجبات المكتملة والنشطة في قاعدة البيانات للعدادات العلوية
        $completedCount = Listing::where('status', 'completed')->count();
        $completeCount = Listing::where('status', 'completed')->sum('quantity');
        $activeCount = Listing::whereIn('status', ['reserved', 'picked_up'])->count();
        $totalCount = $completedCount + $activeCount;

        // حساب معدل تلبية الطلبات بالنسبة المئوية
        $fulfillmentRate = $totalCount > 0 ? round(($completedCount / $totalCount) * 100) : 0;

        // حساب انحناء رسمة الـ SVG الدائرية برمجياً بناءً على النسبة المئوية الحقيقية
        $dashoffset = 376.8 - (376.8 * $fulfillmentRate / 100);

        // إحصائيات الأيام الـ 7 الأخيرة للأعمدة البيانية (بشكل متوافق مع كافة قواعد البيانات)
        $weeklyStats = [
            'الأحد' => 0,
            'الإثنين' => 0,
            'الثلاثاء' => 0,
            'الأربعاء' => 0,
            'الخميس' => 0,
            'الجمعة' => 0,
            'السبت' => 0,
        ];

        // جلب الإعلانات المكتملة في آخر 7 أيام
        $completedListings = Listing::where('status', 'completed')
            ->where('updated_at', '>=', Carbon::now()->subDays(7))
            ->get();

        // خريطة تحويل أرقام الأيام من لغة الكربون إلى اللغة العربية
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
            $dayOfWeek = $listing->updated_at->dayOfWeek; // يعيد رقماً من 0 (الأحد) إلى 6 (السبت)
            $arabicDay = $dayMapping[$dayOfWeek];
            $weeklyStats[$arabicDay]++;
        }

        // حساب الارتفاع المئوي للأعمدة برمجياً لكي لا تتجاوز المساحة المخصصة لها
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
