<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::active()
            ->withCount(['foods' => fn ($query) => $query->available()])
            ->orderBy('sort_order')
            ->get();

        $query = Food::with('category')->available();

        if ($request->filled('category')) {
            $categorySlug = $request->input('category');
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug)->where('is_active', true));
        }

        if ($request->filled('q')) {
            $keyword = trim($request->input('q'));
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->boolean('featured')) {
            $query->featured();
        }

        $effectivePriceSql = 'COALESCE(NULLIF(sale_price, 0), price)';

        if ($request->filled('price_range')) {
            match ($request->input('price_range')) {
                'under_40' => $query->whereRaw("{$effectivePriceSql} < 40000"),
                '40_60' => $query->whereRaw("{$effectivePriceSql} BETWEEN 40000 AND 60000"),
                'over_60' => $query->whereRaw("{$effectivePriceSql} > 60000"),
                default => null,
            };
        } else {
            if ($request->filled('min_price') && is_numeric($request->input('min_price'))) {
                $query->whereRaw("{$effectivePriceSql} >= ?", [(int) $request->input('min_price')]);
            }
            if ($request->filled('max_price') && is_numeric($request->input('max_price'))) {
                $query->whereRaw("{$effectivePriceSql} <= ?", [(int) $request->input('max_price')]);
            }
        }

        $sort = $request->input('sort', 'bestseller');
        match ($sort) {
            'price_asc' => $query->orderByRaw("{$effectivePriceSql} ASC"),
            'price_desc' => $query->orderByRaw("{$effectivePriceSql} DESC"),
            'newest' => $query->latest(),
            default => $query->orderByDesc('sold_count')->orderBy('sort_order'),
        };

        $foods = $query->paginate(12)->withQueryString();

        return view('menu.index', compact('categories', 'foods', 'sort'));
    }

    public function show(Food $food)
    {
        $food->load('category');

        $relatedFoods = Food::with('category')
            ->available()
            ->where('category_id', $food->category_id)
            ->where('id', '!=', $food->id)
            ->orderByDesc('sold_count')
            ->take(4)
            ->get();

        return view('menu.show', compact('food', 'relatedFoods'));
    }
}
