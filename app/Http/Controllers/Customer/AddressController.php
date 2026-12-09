<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\AddressRequest;
use App\Models\Address;
use App\Models\DeliveryArea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        $addresses = $customer->addresses()->orderByDesc('is_default')->latest()->get();
        $areas = DeliveryArea::query()->where('is_active', true)->orderBy('name')->get();

        return view('customer.addresses.index', compact('addresses', 'areas'));
    }

    public function store(AddressRequest $request): RedirectResponse
    {
        $customer = $request->user()->customer;
        abort_if($customer === null, 403);

        DB::transaction(function () use ($request, $customer) {
            $isDefault = $request->boolean('is_default') || $customer->addresses()->count() === 0;

            if ($isDefault) {
                $customer->addresses()->update(['is_default' => false]);
            }

            $customer->addresses()->create([
                'label' => $request->input('label'),
                'recipient_name' => $request->string('recipient_name')->trim()->value(),
                'phone' => trim((string) $request->input('phone')),
                'address_line' => trim((string) $request->input('address_line')),
                'delivery_area_id' => $request->input('delivery_area_id'),
                'postal_code' => $request->input('postal_code'),
                'is_default' => $isDefault,
            ]);
        });

        return back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    public function update(AddressRequest $request, Address $address): RedirectResponse
    {
        $this->authorize('update', $address);

        DB::transaction(function () use ($request, $address) {
            $customer = $request->user()->customer;
            $isDefault = $request->boolean('is_default');

            if ($isDefault) {
                $customer->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }

            $address->update([
                'label' => $request->input('label'),
                'recipient_name' => $request->string('recipient_name')->trim()->value(),
                'phone' => trim((string) $request->input('phone')),
                'address_line' => trim((string) $request->input('address_line')),
                'delivery_area_id' => $request->input('delivery_area_id'),
                'postal_code' => $request->input('postal_code'),
                'is_default' => $isDefault || $address->is_default,
            ]);
        });

        return back()->with('success', 'Alamat berhasil diperbarui.');
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->authorize('delete', $address);

        $address->delete();

        return back()->with('success', 'Alamat berhasil dihapus.');
    }

    public function setDefault(Request $request, Address $address): RedirectResponse
    {
        $this->authorize('update', $address);

        DB::transaction(function () use ($request, $address) {
            $request->user()->customer->addresses()->update(['is_default' => false]);
            $address->update(['is_default' => true]);
        });

        return back()->with('success', 'Alamat utama diperbarui.');
    }
}
