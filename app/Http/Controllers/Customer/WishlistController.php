<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $wishlists = Wishlist::query()
            ->where('customer_id', $customer->id)
            ->with(['product.images', 'product.variants', 'product.category'])
            ->latest()
            ->paginate(12);

        return view('customer.wishlist', compact('wishlists'));
    }

    public function toggle(Request $request, Product $product): RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $wishlist = Wishlist::query()
            ->where('customer_id', $customer->id)
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist !== null) {
            $wishlist->delete();

            return back()->with('success', 'Produk dihapus dari wishlist.');
        }

        Wishlist::query()->create([
            'customer_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        return back()->with('success', 'Produk ditambahkan ke wishlist.');
    }

    public function destroy(Request $request, int $wishlist): RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        Wishlist::query()->where('customer_id', $customer->id)->whereKey($wishlist)->delete();

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }
}
