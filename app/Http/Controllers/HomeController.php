<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::query()
            ->where('is_active', true)
            ->where('position', 'home_hero')
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('sort_order')
            ->get();

        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('sort_order')
            ->get();

        $products = Product::query()
            ->visible()
            ->with(['category', 'images', 'variants'])
            ->latest()
            ->limit(8)
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_published', true)
            ->latest()
            ->limit(6)
            ->get();

        $faqs = Faq::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->limit(5)
            ->get();

        $promotions = Promotion::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->latest()
            ->limit(3)
            ->get();

        return view('public.home', compact(
            'banners',
            'categories',
            'products',
            'testimonials',
            'faqs',
            'promotions'
        ));
    }
}
