<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();

        $query = Gallery::query()
            ->where('is_published', true)
            ->with('category')
            ->orderBy('sort_order')
            ->latest();

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->string('category')->toString()));
        }

        $galleries = $query->paginate(12)->withQueryString();

        return view('public.gallery', compact('galleries', 'categories'));
    }
}
