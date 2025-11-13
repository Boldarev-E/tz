<?php

namespace App\Http\Controllers;

use App\Models\ParserSetting;
use App\Models\Review;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function index(): JsonResponse
    {
        $reviews = Review::orderBy('published_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json($reviews);
    }

    public function stats(): JsonResponse
    {
        $setting = ParserSetting::first();

        return response()->json([
            'average_rating' => $setting?->average_rating ?? 0,
            'total_reviews_count' => $setting?->total_reviews_count ?? 0,
        ]);
    }
}
