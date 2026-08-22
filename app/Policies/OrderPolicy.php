<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /** Buyer, seller, or an admin (for disputes) — nobody else can look up an order by ID. */
    public function view(User $user, Order $order): bool
    {
        return $order->isBuyer($user) || $order->isSeller($user) || $user->is_admin;
    }

    public function pay(User $user, Order $order): bool
    {
        return $order->isBuyer($user);
    }

    public function ship(User $user, Order $order): bool
    {
        return $order->isSeller($user);
    }

    public function confirmDelivery(User $user, Order $order): bool
    {
        return $order->isBuyer($user);
    }

    public function requestReturn(User $user, Order $order): bool
    {
        return $order->isBuyer($user);
    }

    public function respondToReturn(User $user, Order $order): bool
    {
        return $order->isSeller($user);
    }
}
