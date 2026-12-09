<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomOrderOfferRequest;
use App\Models\CustomOrder;
use App\Services\CustomOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomOrderController extends Controller
{
    public function __construct(private readonly CustomOrderService $customOrders)
    {
    }

    public function index(Request $request): View
    {
        $query = CustomOrder::query()->with(['customer.user', 'order'])->withCount('files');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('event_type', 'like', '%' . $term . '%')
                    ->orWhere('product_type', 'like', '%' . $term . '%')
                    ->orWhereHas('customer.user', fn ($u) => $u->where('name', 'like', '%' . $term . '%'));
            });
        }

        $customOrders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.custom-orders.index', compact('customOrders'));
    }

    public function show(CustomOrder $customOrder): View
    {
        $customOrder->load(['customer.user', 'files', 'order']);

        return view('admin.custom-orders.show', compact('customOrder'));
    }

    public function offer(CustomOrderOfferRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        $this->customOrders->offer(
            $customOrder,
            $request->user(),
            (float) $request->input('offer_price'),
            $request->input('offer_note')
        );

        return back()->with('success', 'Penawaran dikirim ke pelanggan.');
    }
}
