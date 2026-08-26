<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Services\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewListingNotification;

class ListingApiController extends Controller
{
    public function store(Request $request, AIService $aiService)
    {
        $user = $request->user();

        if ($user->role !== 'donor' || $user->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'عذراً، هذا الحساب غير مصرح له بنشر التبرعات حالياً.'
            ], 403);
        }

        if (! $request->user()->currentAccessToken()->can('listings:create')) {
            return response()->json([
                'success' => false,
                'message' => 'رمز الوصول هذا لا يملك صلاحية نشر الإعلانات.'
            ], 403);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'in:cooked,dry,fresh'],
            'expiry_time' => ['required', 'date', 'after:now'],
            'address' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ]);

        $aiResult = $aiService->generateDescriptionAndAllergens($request->title);
        $description = ($aiResult['description'] ?? 'فائض طعام مجهز وموثق تلقائياً.') . "\n\n⚠️ " . ($aiResult['allergens'] ?? '');

        $listing = $user->listings()->create([
            'title' => $request->title,
            'description' => $description,
            'quantity' => $request->quantity,
            'category' => $request->category,
            'expiry_time' => $request->expiry_time,
            'address' => $request->address ?? $user->profile->address ?? 'مقر الفندق الرئيسي',
            'latitude' => $request->latitude ?? $user->profile->latitude ?? 31.5000,
            'longitude' => $request->longitude ?? $user->profile->longitude ?? 34.4667,
        ]);

        $allCharities = \App\Models\User::where('role', 'receiver')->get();
        if ($allCharities->isNotEmpty()) {
            Notification::send($allCharities, new NewListingNotification($listing));
        }

        return response()->json([
            'success' => true,
            'message' => 'تم استلام وتوثيق إعلان الفائض من نظام الكاشير ونشره حياً بنجاح!',
            'listing_id' => $listing->id,
            'title' => $listing->title,
        ], 201);
    }
}
