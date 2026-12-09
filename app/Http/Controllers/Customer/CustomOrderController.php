<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\CustomOrderConvertRequest;
use App\Http\Requests\Customer\CustomOrderRequest;
use App\Http\Requests\Customer\CustomOrderResponseRequest;
use App\Models\CustomOrder;
use App\Models\DeliveryArea;
use App\Services\CustomOrderService;
use App\Support\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomOrderController extends Controller
{
    public function __construct(
        private readonly CustomOrderService $customOrders,
        private readonly SettingService $settings
    ) {
    }

    public function index(Request $request): View
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $customOrders = CustomOrder::query()
            ->forCustomer($customer->id)
            ->withCount('files')
            ->latest()
            ->paginate(10);

        return view('customer.custom-orders.index', compact('customOrders'));
    }

    public function create(): View
    {
        return view('customer.custom-orders.create');
    }

    public function store(CustomOrderRequest $request): RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $customOrder = $this->customOrders->create(
            $customer,
            $request->validated(),
            $request->file('files', [])
        );

        return redirect()
            ->route('customer.custom-orders.show', $customOrder)
            ->with('success', 'Pengajuan custom order terkirim. Admin akan menghubungi Anda dengan penawaran.');
    }

    public function show(Request $request, CustomOrder $customOrder): View
    {
        $this->authorize('view', $customOrder);

        $customOrder->load(['files', 'order', 'customer.user']);

        $areas = DeliveryArea::query()->where('is_active', true)->orderBy('name')->get();
        $codEnabled = $this->settings->bool('cod_enabled', false);

        return view('customer.custom-orders.show', compact('customOrder', 'areas', 'codEnabled'));
    }

    public function respond(CustomOrderResponseRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        $this->authorize('respond', $customOrder);

        $accept = $request->input('decision') === 'accept';

        $this->customOrders->respond($customOrder, $request->user(), $accept, $request->input('note'));

        return back()->with('success', $accept ? 'Penawaran disetujui. Silakan lanjutkan ke pemesanan.' : 'Penawaran ditolak.');
    }

    public function convert(CustomOrderConvertRequest $request, CustomOrder $customOrder): RedirectResponse
    {
        $this->authorize('convert', $customOrder);

        $order = $this->customOrders->convert($customOrder, $request->user(), $request->validated());

        return redirect()
            ->route('customer.orders.show', $order)
            ->with('success', 'Custom order berhasil dikonversi menjadi pesanan.');
    }

    public function cancel(Request $request, CustomOrder $customOrder): RedirectResponse
    {
        $this->authorize('cancel', $customOrder);

        $validated = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:500']]);

        $this->customOrders->cancel($customOrder, $request->user(), $validated['reason']);

        return back()->with('success', 'Custom order dibatalkan.');
    }
}
