<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $notifications = $request->user()->appNotifications()->latest()->paginate(20);

        return view('admin.notifications.index', compact('notifications'));
    }

    public function markRead(Request $request, Notification $notification): RedirectResponse
    {
        abort_unless((int) $notification->user_id === (int) $request->user()->id, 403);

        $notification->markAsRead();

        $orderId = $notification->data['order_id'] ?? null;
        $customOrderId = $notification->data['custom_order_id'] ?? null;

        if ($orderId !== null) {
            return redirect()->route('admin.orders.show', $orderId);
        }

        if ($customOrderId !== null) {
            return redirect()->route('admin.custom-orders.show', $customOrderId);
        }

        return back();
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->user()->appNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function broadcast(Request $request, NotificationService $notifications): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'audience' => ['required', 'in:customers,admins,all'],
        ]);

        $query = User::query()->where('is_active', true);

        if ($validated['audience'] === 'customers') {
            $query->where('role', 'customer');
        } elseif ($validated['audience'] === 'admins') {
            $query->where('role', 'admin');
        }

        $count = 0;

        $query->select('id')->chunkById(200, function ($users) use ($notifications, $validated, &$count) {
            foreach ($users as $user) {
                $notifications->toUser(
                    $user->id,
                    $validated['title'],
                    $validated['message'],
                    ['broadcast' => true],
                    'broadcast'
                );
                $count++;
            }
        });

        return back()->with('success', "Notifikasi terkirim ke {$count} pengguna.");
    }
}
