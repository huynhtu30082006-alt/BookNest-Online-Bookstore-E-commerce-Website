<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the customers.
     */
    public function index(Request $request)
    {
        // Only display customer accounts
        $query = User::where('role', 'customer');

        // Search customer by name or email
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', "%{$search}%")
                    ->orWhere('email', 'ilike', "%{$search}%");
            });
        }

        $customers = $query->withCount('orders')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    /**
     * Display the specified customer details and order history.
     */
    public function show(User $customer)
    {
        // Prevent access to admin accounts
        abort_unless($customer->role === 'customer', 404);

        $customer->load('orders.items.product', 'orders.coupon');

        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Lock or unlock a customer account.
     */
    public function updateStatus(Request $request, User $customer)
    {
        // Prevent updating admin accounts
        abort_unless($customer->role === 'customer', 404);

        $validated = $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $customer->is_active = $validated['is_active'];
        $customer->save();

        $message = $customer->is_active
            ? 'Customer account has been unlocked successfully.'
            : 'Customer account has been locked successfully.';

        return redirect()
            ->back()
            ->with('success', $message);
    }
}