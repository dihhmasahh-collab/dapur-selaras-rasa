<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CancelOrderRequest;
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
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $query = Order::query()
            ->forCustomer($customer->id)
            ->with(['items', 'deliveryArea', 'review'])
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $query->where('order_number', 'like', '%' . $request->string('q')->toString() . '%');
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $order->load([
            'items.category',
            'deliveryArea',
            'payments.verifiedBy',
            'statusHistory.changedBy',
            'review',
            'customOrder.files',
            'voucher',
        ]);

        $banks = \App\Models\BankAccount::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('customer.orders.show', compact('order', 'banks'));
    }

    public function cancel(CancelOrderRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('cancel', $order);

        $this->statuses->cancel($order, $request->user(), (string) $request->input('reason'), 'customer');

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function invoice(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['items', 'deliveryArea', 'payments', 'customer.user']);

        return view('customer.orders.invoice', compact('order'));
    }
}
