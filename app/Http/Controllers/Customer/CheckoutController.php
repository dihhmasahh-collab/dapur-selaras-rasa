<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CheckoutRequest;
use App\Models\BankAccount;
use App\Models\DeliveryArea;
use App\Services\CheckoutService;
use App\Services\PricingService;
use App\Support\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkout,
        private readonly PricingService $pricing,
        private readonly SettingService $settings
    ) {
    }

    public function index(Request $request): View|RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $cart = $customer->cart;

        if ($cart === null || $cart->items()->count() === 0) {
            return redirect()->route('customer.cart')->with('error', 'Keranjang masih kosong.');
        }

        $items = $cart->items()->with(['variant.product.images', 'variant.product.category'])->get();
        $subtotal = $items->sum(fn ($item) => ((float) $item->variant->product->price_base + (float) $item->variant->price_adjustment) * $item->quantity);

        $addresses = $customer->addresses()->orderByDesc('is_default')->get();
        $areas = DeliveryArea::query()->where('is_active', true)->orderBy('shipping_cost')->get();
        $banks = BankAccount::query()->where('is_active', true)->orderBy('sort_order')->get();
        $codEnabled = $this->settings->bool('cod_enabled', false);
        $dpPercentage = $this->pricing->configuredDpPercentage() ?? 50.0;

        return view('customer.checkout', compact(
            'items',
            'subtotal',
            'addresses',
            'areas',
            'banks',
            'codEnabled',
            'dpPercentage'
        ));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $order = $this->checkout->placeOrder($customer, $request->validated());

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}
