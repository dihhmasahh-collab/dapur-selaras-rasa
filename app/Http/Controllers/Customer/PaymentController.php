<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\PaymentProofRequest;
use App\Models\BankAccount;
use App\Models\Order;
use App\Services\PaymentVerificationService;
use App\Services\PricingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentVerificationService $payments,
        private readonly PricingService $pricing
    ) {
    }

    public function show(Request $request, Order $order): View|RedirectResponse
    {
        $this->authorize('view', $order);

        if ($order->isCod()) {
            return redirect()->route('customer.orders.show', $order);
        }

        $order->load(['payments.verifiedBy', 'items']);

        if ($order->isFullyPaid()) {
            return redirect()->route('customer.orders.show', $order)->with('success', 'Pesanan sudah lunas.');
        }

        $banks = BankAccount::query()->where('is_active', true)->orderBy('sort_order')->get();
        [$stage, $amount] = $this->payments->nextStage($order);
        $pending = $order->payments()->where('status', 'pending')->exists();

        return view('customer.payment', compact('order', 'banks', 'stage', 'amount', 'pending'));
    }

    public function upload(PaymentProofRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('pay', $order);

        $this->payments->submitProof(
            $order,
            $request->user(),
            $request->file('proof'),
            $request->input('note')
        );

        return back()->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    }
}
