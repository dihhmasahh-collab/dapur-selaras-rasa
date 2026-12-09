<?php

namespace App\Policies;

use App\Models\CustomOrder;
use App\Models\User;

class CustomOrderPolicy
{
    public function view(User $user, CustomOrder $customOrder): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCustomer()
            && (int) $user->customer?->id === (int) $customOrder->customer_id;
    }

    public function respond(User $user, CustomOrder $customOrder): bool
    {
        return $this->view($user, $customOrder)
            && $user->isCustomer()
            && $customOrder->status === CustomOrder::OFFERED;
    }

    public function cancel(User $user, CustomOrder $customOrder): bool
    {
        return $this->view($user, $customOrder)
            && $customOrder->canBeCancelled();
    }

    public function convert(User $user, CustomOrder $customOrder): bool
    {
        return $this->view($user, $customOrder)
            && $user->isCustomer()
            && $customOrder->status === CustomOrder::ACCEPTED
            && $customOrder->order === null;
    }
}
