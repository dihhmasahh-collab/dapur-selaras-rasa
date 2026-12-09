<?php

namespace App\Policies;

use App\Models\Address;
use App\Models\User;

class AddressPolicy
{
    public function view(User $user, Address $address): bool
    {
        return $user->isAdmin()
            || ($user->isCustomer() && (int) $user->customer?->id === (int) $address->customer_id);
    }

    public function update(User $user, Address $address): bool
    {
        return $user->isCustomer() && (int) $user->customer?->id === (int) $address->customer_id;
    }

    public function delete(User $user, Address $address): bool
    {
        return $this->update($user, $address);
    }
}
