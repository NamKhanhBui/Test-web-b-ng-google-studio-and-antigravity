<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use App\Models\Promotion;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()
            ->withCount(['foods' => fn ($query) => $query->available()])
            ->orderBy('sort_order')
            ->get();

        $featuredFoods = Food::with('category')
            ->available()
            ->featured()
            ->orderByDesc('sold_count')
            ->take(8)
            ->get();

        $bestSellers = Food::with('category')
            ->available()
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        $promotions = Promotion::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->orderByDesc('discount_value')
            ->take(3)
            ->get();

        return view('home', compact('categories', 'featuredFoods', 'bestSellers', 'promotions'));
    }
}
