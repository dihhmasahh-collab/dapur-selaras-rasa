<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $query = Product::query()
            ->visible()
            ->with(['category', 'images', 'variants'])
            ->search($request->string('q')->toString());

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')->toString()));
        }

        if ($request->filled('price_min')) {
            $query->where('price_base', '>=', (float) $request->input('price_min'));
        }

        if ($request->filled('price_max')) {
            $query->where('price_base', '<=', (float) $request->input('price_max'));
        }

        match ($request->string('sort')->toString()) {
            'price_asc' => $query->orderBy('price_base'),
            'price_desc' => $query->orderByDesc('price_base'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $selectedCategory = $categories->firstWhere('slug', $request->string('category')->toString());

        return view('public.catalog', compact('products', 'categories', 'selectedCategory'));
    }
}
