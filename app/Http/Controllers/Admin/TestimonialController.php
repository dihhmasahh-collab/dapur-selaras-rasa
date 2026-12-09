<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $testimonials = Testimonial::query()->latest()->paginate(20);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $testimonial = Testimonial::query()->create([
            'name' => $request->string('name')->trim()->value(),
            'content' => $request->string('content')->trim()->value(),
            'rating' => $request->input('rating'),
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->audit->record('testimonial.created', $testimonial, null, $testimonial->only(['name', 'rating', 'is_published']));

        return back()->with('success', 'Testimoni ditambahkan.');
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $old = $testimonial->only(['name', 'rating', 'is_published']);
        $testimonial->update([
            'name' => $request->string('name')->trim()->value(),
            'content' => $request->string('content')->trim()->value(),
            'rating' => $request->input('rating'),
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->audit->record('testimonial.updated', $testimonial, $old, $testimonial->only(['name', 'rating', 'is_published']));

        return back()->with('success', 'Testimoni diperbarui.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();
        $this->audit->record('testimonial.deleted', $testimonial, ['name' => $testimonial->name], null);

        return back()->with('success', 'Testimoni dihapus.');
    }
}
