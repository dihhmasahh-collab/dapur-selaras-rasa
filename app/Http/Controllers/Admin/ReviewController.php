<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $reviews = Review::query()
            ->with(['order.customer.user', 'order.items'])
            ->latest()
            ->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function toggle(Request $request, Review $review): RedirectResponse
    {
        $review->update(['is_published' => ! $review->is_published]);

        $this->audit->record(
            $review->is_published ? 'review.published' : 'review.unpublished',
            $review,
            null,
            ['is_published' => $review->is_published],
            $request->user()
        );

        return back()->with('success', 'Status publikasi ulasan diperbarui.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();
        $this->audit->record('review.deleted', $review, ['rating' => $review->rating], null);

        return back()->with('success', 'Ulasan dihapus.');
    }
}
