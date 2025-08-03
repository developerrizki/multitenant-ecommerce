<?php
// app/Policies/OrderPolicy.php

namespace App\Policies;

use App\Models\Tenant\User;
use App\Models\Tenant\Order;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->hasRole('admin');
    }
}