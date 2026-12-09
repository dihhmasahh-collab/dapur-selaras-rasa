<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentRejectRequest;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentVerificationService $payments)
    {
    }

    public function index(Request $request): View
    {
        $query = Payment::query()->with(['order.customer.user', 'verifiedBy']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->whereHas('order', fn ($q) => $q->where('order_number', 'like', '%' . $term . '%'));
        }

        $payments = $query->latest()->paginate(15)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order.customer.user', 'order.items', 'verifiedBy']);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $this->payments->verify($payment, $request->user());

        return back()->with('success', 'Pembayaran diverifikasi.');
    }

    public function reject(PaymentRejectRequest $request, Payment $payment): RedirectResponse
    {
        $this->payments->reject($payment, $request->user(), (string) $request->input('rejection_reason'));

        return back()->with('success', 'Pembayaran ditolak.');
    }

    public function codSettlement(Request $request, Order $order): RedirectResponse
    {
        $this->payments->recordCodSettlement($order, $request->user(), $request->input('note'));

        return back()->with('success', 'Pelunasan COD dicatat.');
    }
}
