<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isCustomer()
            && (int) $user->customer?->id === (int) $order->customer_id;
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($order->status === 'dibatalkan') {
            return false;
        }

        if ($user->isAdmin()) {
            return in_array($order->status, config('shop.cancellable_by_admin', []), true);
        }

        return $user->isCustomer()
            && (int) $user->customer?->id === (int) $order->customer_id
            && in_array($order->status, config('shop.cancellable_by_customer', []), true);
    }

    public function pay(User $user, Order $order): bool
    {
        return $user->isCustomer()
            && (int) $user->customer?->id === (int) $order->customer_id
            && in_array($order->status, ['menunggu_pembayaran', 'pembayaran_diverifikasi', 'dikonfirmasi'], true)
            && ! $order->isFullyPaid();
    }

    public function review(User $user, Order $order): bool
    {
        return $user->isCustomer()
            && (int) $user->customer?->id === (int) $order->customer_id
            && $order->canBeReviewed();
    }
}
