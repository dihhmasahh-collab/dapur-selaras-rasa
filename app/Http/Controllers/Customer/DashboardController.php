<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer;

        abort_if($customer === null, 403);

        $orders = Order::query()->forCustomer($customer->id);

        $stats = [
            'total' => (clone $orders)->count(),
            'active' => (clone $orders)->whereNotIn('status', ['selesai', 'dibatalkan'])->count(),
            'completed' => (clone $orders)->where('status', 'selesai')->count(),
            'custom' => CustomOrder::query()->forCustomer($customer->id)->count(),
        ];

        $recentOrders = (clone $orders)
            ->with(['items', 'deliveryArea'])
            ->latest()
            ->limit(5)
            ->get();

        $unread = $request->user()->appNotifications()->whereNull('read_at')->count();

        $wishlistCount = $customer->wishlists()->count();

        $activeCustom = CustomOrder::query()
            ->forCustomer($customer->id)
            ->whereIn('status', [CustomOrder::WAITING, CustomOrder::OFFERED, CustomOrder::ACCEPTED])
            ->latest()
            ->limit(3)
            ->get();

        return view('customer.dashboard', compact('customer', 'stats', 'recentOrders', 'unread', 'wishlistCount', 'activeCustom'));
    }
}
