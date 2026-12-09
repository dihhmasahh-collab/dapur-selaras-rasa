<?php

namespace App\Http\Controllers;

use App\Models\Testimonial;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::query()
            ->where('is_published', true)
            ->latest()
            ->paginate(12);

        return view('public.testimonials', compact('testimonials'));
    }
}
