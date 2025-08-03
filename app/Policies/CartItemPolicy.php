<?php
// app/Policies/CartItemPolicy.php

namespace App\Policies;

use App\Models\Tenant\User;
use App\Models\Tenant\CartItem;

class CartItemPolicy
{
    public function update(User $user, CartItem $cartItem): bool
    {
        return $user->id === $cartItem->user_id;
    }

    public function delete(User $user, CartItem $cartItem): bool
    {
        return $user->id === $cartItem->user_id;
    }
}