<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeliveryAreaRequest;
use App\Models\DeliveryArea;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryAreaController extends Controller
{
    public function __construct(private readonly AuditLogService $audit)
    {
    }

    public function index(Request $request): View
    {
        $areas = DeliveryArea::query()->orderBy('shipping_cost')->paginate(20);

        return view('admin.delivery-areas.index', compact('areas'));
    }

    public function store(DeliveryAreaRequest $request): RedirectResponse
    {
        $area = DeliveryArea::query()->create($this->payload($request));
        $this->audit->record('delivery_area.created', $area, null, $area->only(['name', 'shipping_cost']));

        return back()->with('success', 'Area pengiriman dibuat.');
    }

    public function update(DeliveryAreaRequest $request, DeliveryArea $deliveryArea): RedirectResponse
    {
        $old = $deliveryArea->only(['name', 'shipping_cost', 'is_active']);
        $deliveryArea->update($this->payload($request));
        $this->audit->record('delivery_area.updated', $deliveryArea, $old, $deliveryArea->only(['name', 'shipping_cost', 'is_active']));

        return back()->with('success', 'Area pengiriman diperbarui.');
    }

    public function destroy(DeliveryArea $deliveryArea): RedirectResponse
    {
        if ($deliveryArea->orders()->exists()) {
            $deliveryArea->update(['is_active' => false]);

            return back()->with('success', 'Area pernah dipakai pesanan, jadi hanya dinonaktifkan.');
        }

        $deliveryArea->delete();
        $this->audit->record('delivery_area.deleted', $deliveryArea, ['name' => $deliveryArea->name], null);

        return back()->with('success', 'Area pengiriman dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(DeliveryAreaRequest $request): array
    {
        return [
            'name' => $request->string('name')->trim()->value(),
            'shipping_cost' => $request->input('shipping_cost'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
