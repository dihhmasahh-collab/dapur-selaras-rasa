<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CancelOrderRequest as AdminCancelOrderRequest;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(private readonly OrderStatusService $statuses)
    {
    }

    public function index(Request $request): View
    {
        $query = Order::query()->with(['customer.user', 'items', 'latestPayment']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('order_number', 'like', '%' . $term . '%')
                    ->orWhere('recipient_name', 'like', '%' . $term . '%')
                    ->orWhere('recipient_phone', 'like', '%' . $term . '%');
            });
        }

        if ($request->filled('from')) {
            $query->whereDate('event_date', '>=', $request->date('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('event_date', '<=', $request->date('to'));
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->string('payment_method')->toString());
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load([
            'items.category',
            'customer.user',
            'deliveryArea',
            'payments.verifiedBy',
            'statusHistory.changedBy',
            'voucher',
            'review',
            'customOrder.files',
        ]);

        $nextStatuses = $this->statuses->nextStatuses($order);

        return view('admin.orders.show', compact('order', 'nextStatuses'));
    }

    public function updateStatus(OrderStatusRequest $request, Order $order): RedirectResponse
    {
        $to = (string) $request->input('status');

        if ($to === 'dibatalkan') {
            $validated = $request->validate(['note' => ['required', 'string', 'min:5', 'max:500']]);
            $this->statuses->cancel($order, $request->user(), $validated['note'], 'admin');

            return back()->with('success', 'Pesanan dibatalkan.');
        }

        $this->statuses->transition($order, $to, $request->user(), $request->input('note'), 'admin');

        return back()->with('success', 'Status pesanan diperbarui menjadi ' . status_label($to) . '.');
    }

    public function cancel(AdminCancelOrderRequest $request, Order $order): RedirectResponse
    {
        $this->statuses->cancel($order, $request->user(), (string) $request->input('reason'), 'admin');

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}
