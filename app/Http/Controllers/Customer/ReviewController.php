<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ReviewRequest;
use App\Models\Order;
use App\Models\Review;
use App\Services\AuditLogService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function __construct(
        private readonly AuditLogService $audit,
        private readonly NotificationService $notifications
    ) {
    }

    public function store(ReviewRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('review', $order);

        $review = Review::query()->create([
            'order_id' => $order->id,
            'rating' => (int) $request->input('rating'),
            'comment' => $request->input('comment'),
            'is_published' => true,
        ]);

        $this->audit->record('review.created', $review, null, [
            'order_number' => $order->order_number,
            'rating' => $review->rating,
        ], $request->user());

        $this->notifications->toAdmins(
            'Ulasan pesanan baru',
            'Pesanan ' . $order->order_number . ' menerima ulasan ' . $review->rating . '/5.',
            ['order_id' => $order->id],
            'review'
        );

        return back()->with('success', 'Terima kasih atas ulasan Anda.');
    }
}
