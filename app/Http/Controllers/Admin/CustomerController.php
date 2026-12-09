<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()
            ->where('role', 'customer')
            ->with('customer')
            ->withCount('orders');

        if ($request->filled('q')) {
            $term = $request->string('q')->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', '%' . $term . '%')
                    ->orWhere('email', 'like', '%' . $term . '%')
                    ->orWhere('phone', 'like', '%' . $term . '%');
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['user', 'addresses.deliveryArea']);

        $orders = $customer->orders()->with('items')->latest()->limit(10)->get();
        $customOrders = $customer->customOrders()->latest()->limit(10)->get();
        $stats = [
            'orders' => $customer->orders()->count(),
            'spent' => (float) $customer->orders()->where('status', 'selesai')->sum('amount_paid'),
            'custom' => $customer->customOrders()->count(),
        ];

        return view('admin.customers.show', compact('customer', 'orders', 'customOrders', 'stats'));
    }
}
