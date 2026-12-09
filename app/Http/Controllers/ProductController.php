<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(string $slug): View
    {
        $product = Product::query()
            ->visible()
            ->with(['category', 'images', 'variants' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Product::query()
            ->visible()
            ->with(['images', 'variants'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->limit(4)
            ->get();

        $reviews = Review::query()
            ->where('is_published', true)
            ->whereHas('order.items', fn ($q) => $q->where('product_id', $product->id))
            ->with(['order.customer.user'])
            ->latest()
            ->limit(6)
            ->get();

        return view('public.product', compact('product', 'related', 'reviews'));
    }
}
