<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\CapacityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, CapacityService $capacity): View
    {
        $today = now()->toDateString();

        $revenue = (float) Payment::query()
            ->where('status', 'verified')
            ->whereDate('verified_at', '>=', now()->subDays(30)->toDateString())
            ->sum('amount');

        $stats = [
            'orders_today' => Order::query()->whereDate('created_at', $today)->count(),
            'orders_pending' => Order::query()->where('status', 'menunggu_pembayaran')->count(),
            'orders_active' => Order::query()->whereNotIn('status', ['selesai', 'dibatalkan'])->count(),
            'revenue_30d' => $revenue,
            'payments_pending' => Payment::query()->where('status', 'pending')->count(),
            'custom_pending' => CustomOrder::query()->where('status', CustomOrder::WAITING)->count(),
            'customers' => User::query()->where('role', 'customer')->count(),
            'products' => Product::query()->count(),
        ];

        $recentOrders = Order::query()
            ->with(['customer.user', 'items'])
            ->latest()
            ->limit(8)
            ->get();

        $pendingPayments = Payment::query()
            ->where('status', 'pending')
            ->with(['order.customer.user'])
            ->latest()
            ->limit(6)
            ->get();

        $lowCapacity = \App\Models\DailyCapacity::query()
            ->whereDate('date', '>=', $today)
            ->whereDate('date', '<=', now()->addDays(14)->toDateString())
            ->whereNotNull('capacity_max')
            ->with('category')
            ->orderBy('date')
            ->get()
            ->filter(fn ($row) => $row->capacity_max > 0 && ($row->reserved_units / max(1, $row->capacity_max)) >= 0.8)
            ->take(6);

        $chart = Order::query()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->whereDate('created_at', '>=', now()->subDays(6)->toDateString())
            ->groupBy('day')
            ->pluck('total', 'day');

        $chartDays = collect(range(6, 0))->map(function ($days) use ($chart) {
            $date = now()->subDays($days)->toDateString();

            return [
                'date' => $date,
                'label' => now()->subDays($days)->format('d M'),
                'total' => (int) ($chart[$date] ?? 0),
            ];
        });

        $topProducts = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('order_items.product_name, SUM(order_items.quantity) as qty, SUM(order_items.line_total) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('qty')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'pendingPayments',
            'lowCapacity',
            'chartDays',
            'topProducts'
        ));
    }
}
