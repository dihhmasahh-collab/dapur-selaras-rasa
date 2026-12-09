<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\ProfileUpdateRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $customer = $user->customer ?? Customer::query()->create(['user_id' => $user->id]);

        return view('customer.profile', compact('user', 'customer'));
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($request, $user) {
            $data = [
                'name' => $request->string('name')->trim()->value(),
                'phone' => $request->filled('phone') ? trim((string) $request->input('phone')) : null,
            ];

            if ($request->filled('password')) {
                $data['password'] = (string) $request->input('password');
            }

            $user->update($data);

            $customer = $user->customer ?? Customer::query()->create(['user_id' => $user->id]);
            $customer->update(['birth_date' => $request->input('birth_date') ?: null]);
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
