<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->appNotifications()
            ->latest()
            ->paginate(15);

        return view('customer.notifications', compact('notifications'));
    }

    public function markRead(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id, 403);

        $notification->markAsRead();

        $orderId = $notification->data['order_id'] ?? null;
        $customOrderId = $notification->data['custom_order_id'] ?? null;

        if ($request->user()->isAdmin() && $orderId !== null) {
            return redirect()->route('admin.orders.show', $orderId);
        }

        if ($orderId !== null) {
            return redirect()->route('customer.orders.show', $orderId);
        }

        if ($customOrderId !== null) {
            return redirect()->route('customer.custom-orders.show', $customOrderId);
        }

        return back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
