<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::role('customer');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'inactive') {
                $query->whereNull('email_verified_at');
            }
        }

        $customers = $query->withCount(['orders'])
            ->latest()
            ->paginate(15);

        return response()->json($customers);
    }

    public function show(User $customer)
    {
        // Ensure the user is a customer
        if (!$customer->hasRole('customer')) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json($customer->load(['orders' => function ($query) {
            $query->latest()->limit(10);
        }]));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'email_verified' => 'boolean',
        ]);

        $customer = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => $request->email_verified ? now() : null,
        ]);

        $customer->assignRole('customer');

        return response()->json($customer->load('roles'), 201);
    }

    public function update(Request $request, User $customer)
    {
        // Ensure the user is a customer
        if (!$customer->hasRole('customer')) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($customer->id)
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'email_verified' => 'boolean',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        if ($request->has('email_verified')) {
            $updateData['email_verified_at'] = $request->email_verified ? now() : null;
        }

        $customer->update($updateData);

        return response()->json($customer->load('roles'));
    }

    public function destroy(User $customer)
    {
        // Ensure the user is a customer
        if (!$customer->hasRole('customer')) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        // Check if customer has orders
        if ($customer->orders()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete customer with existing orders'
            ], 422);
        }

        $customer->delete();

        return response()->json(['message' => 'Customer deleted successfully']);
    }

    public function toggleStatus(User $customer)
    {
        // Ensure the user is a customer
        if (!$customer->hasRole('customer')) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->update([
            'email_verified_at' => $customer->email_verified_at ? null : now()
        ]);

        return response()->json([
            'message' => 'Customer status updated successfully',
            'customer' => $customer
        ]);
    }
}
