<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\CartItem;
use App\Models\Tenant\Product;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    use AuthorizesRequests;
    
    public function index(Request $request)
    {
        $cartItems = $request->user()->cartItems()->with('product')->get();
        
        $total = $cartItems->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return response()->json([
            'items' => $cartItems,
            'total' => $total,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Validasi user terlebih dahulu
        $user = $request->user();
        if (!$user) {
            return response()->json([
                'message' => 'User not authenticated',
            ], 401);
        }

        // Debug: Cek user ID
        Log::info('User ID: ' . $user->id);
        Log::info('User exists in DB: ' . \App\Models\User::where('id', $user->id)->exists());

        $product = Product::findOrFail($request->product_id);

        // Cek apakah item sudah ada di cart
        $existingCartItem = CartItem::where('user_id', $user->id)
                                    ->where('product_id', $request->product_id)
                                    ->first();

        // Hitung total quantity yang akan ada di cart
        $totalQuantity = $existingCartItem 
                        ? $existingCartItem->quantity + $request->quantity 
                        : $request->quantity;

        // Validasi stock dengan total quantity
        if ($product->stock_quantity < $totalQuantity) {
            return response()->json([
                'message' => 'Insufficient stock available. Available stock: ' . $product->stock_quantity,
            ], 400);
        }

        try {
            if ($existingCartItem) {
                // Update quantity jika item sudah ada
                $existingCartItem->increment('quantity', $request->quantity);
                $cartItem = $existingCartItem;
            } else {
                // Buat item baru jika belum ada
                $cartItem = CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $request->product_id,
                    'quantity' => $request->quantity,
                ]);
            }

            return response()->json($cartItem->load('product'), 201);
            
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle foreign key constraint error
            if ($e->getCode() == 23000) {
                return response()->json([
                    'message' => 'Invalid user or product reference',
                    'error' => 'Foreign key constraint violation'
                ], 400);
            }
            
            throw $e;
        }
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $this->authorize('update', $cartItem);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($cartItem->product->stock_quantity < $request->quantity) {
            return response()->json([
                'message' => 'Insufficient stock available',
            ], 400);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return response()->json($cartItem->load('product'));
    }

    public function remove(Request $request, CartItem $cartItem)
    {
        $this->authorize('delete', $cartItem);

        $cartItem->delete();

        return response()->json(['message' => 'Item removed from cart']);
    }

    public function clear(Request $request)
    {
        $request->user()->cartItems()->delete();

        return response()->json(['message' => 'Cart cleared']);
    }
}