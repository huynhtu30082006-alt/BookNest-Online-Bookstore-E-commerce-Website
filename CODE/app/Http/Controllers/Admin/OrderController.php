<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {}

    /**
     * Display a listing of the orders with search and pagination.
     */
    public function index(Request $request)
    {
        $query = Order::with('user');

        // Search order by ID or customer name
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw(
                    'CAST(id AS TEXT) LIKE ?',
                    ["%{$search}%"]
                )
                ->orWhere('guest_name', 'ilike', "%{$search}%")
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'ilike', "%{$search}%");
                });
            });
        }

        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified order details.
     */
    public function show(Order $order)
    {
        $order->load('items.product', 'user', 'coupon');

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update the status of the specified order.
     */
    public function update(Request $request, Order $order)
    {
        if ($order->status === 'Cancelled') {
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('error', 'Cancelled orders cannot be updated.');
        }

        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                'in:Pending,Confirmed,Shipping,Completed,Cancelled'
            ],
        ]);

        $newStatus = $validated['status'];

        if ($newStatus === $order->status) {
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('info', 'Order status is unchanged.');
        }

        if ($newStatus === 'Cancelled') {
            try {
                $this->orderService->cancel($order);

                return redirect()
                    ->route('admin.orders.show', $order->id)
                    ->with('success', 'Order cancelled, stock restored, and payment updated.');
            } catch (\Throwable $e) {
                return redirect()
                    ->route('admin.orders.show', $order->id)
                    ->with('error', $e->getMessage());
            }
        }

        $allowedTransitions = [
            'Pending'   => ['Confirmed'],
            'Confirmed' => ['Shipping'],
            'Shipping'  => ['Completed'],
            'Completed' => [],
            'Cancelled' => [],
        ];

        if (! in_array($newStatus, $allowedTransitions[$order->status] ?? [], true)) {
            return redirect()
                ->route('admin.orders.show', $order->id)
                ->with('error', "Invalid status transition from {$order->status} to {$newStatus}.");
        }

        $order->status = $newStatus;

        if ($newStatus === 'Completed' && strtoupper((string) $order->payment_method) === 'COD') {
            $order->payment_status = 'Paid';
        }

        $order->save();

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully.');
    }
}
