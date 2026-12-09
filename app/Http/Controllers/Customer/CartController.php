<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CartAddRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart)
    {
    }

    public function index(Request $request): View
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $cart = $customer->cart;
        $items = $cart === null
            ? collect()
            : $cart->items()->with(['variant.product.images', 'variant.product.category'])->get();

        $subtotal = $items->sum(fn ($item) => ((float) $item->variant->product->price_base + (float) $item->variant->price_adjustment) * $item->quantity);

        return view('customer.cart', compact('items', 'subtotal'));
    }

    public function add(CartAddRequest $request): RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $this->cart->add($customer, (int) $request->input('product_variant_id'), (int) $request->input('quantity'));

        return redirect()->route('customer.cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, int $item): RedirectResponse
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:999']]);

        $this->cart->update($request->user()->customer, $item, (int) $request->input('quantity'));

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Request $request, int $item): RedirectResponse
    {
        $this->cart->remove($request->user()->customer, $item);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
