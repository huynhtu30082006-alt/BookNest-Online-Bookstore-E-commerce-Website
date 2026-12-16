<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    /**
     * Display coupons with search and pagination.
     */
    public function index(Request $request)
    {
        $query = Coupon::query();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->whereRaw(
                'LOWER(code) LIKE LOWER(?)',
                ["%{$search}%"]
            );
        }

        $coupons = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    /**
     * Show the form for creating a coupon.
     */
    public function create()
    {
        return view('admin.coupons.create');
    }

    /**
     * Store a newly created coupon.
     */
    public function store(Request $request)
    {
        $validated = $this->validateCoupon($request);

        Coupon::create($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    /**
     * Show the form for editing a coupon.
     */
    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    /**
     * Update the specified coupon.
     */
    public function update(Request $request, Coupon $coupon)
    {
        $validated = $this->validateCoupon($request, $coupon);

        $coupon->update($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon updated successfully.');
    }

    /**
     * Deactivate instead of permanently deleting a coupon.
     */
    public function destroy(Coupon $coupon)
    {
        $coupon->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'Coupon deactivated successfully.');
    }

    /**
     * Normalize and validate coupon information.
     */
    private function validateCoupon(
        Request $request,
        ?Coupon $coupon = null
    ): array {
        $code = $request->input('code');

        // Normalize before checking uniqueness
        if (is_string($code)) {
            $request->merge([
                'code' => strtoupper(trim($code)),
            ]);
        }

        $uniqueCode = Rule::unique('coupons', 'code');

        if ($coupon !== null) {
            $uniqueCode->ignore($coupon->id);
        }

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                $uniqueCode,
            ],
            'discount_value' => [
                'required',
                'integer',
                'min:1',
                'max:2147483647',
            ],
            'min_order_value' => [
                'nullable',
                'integer',
                'min:0',
                'max:2147483647',
            ],
            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ]);

        $validated['min_order_value'] =
            $validated['min_order_value'] ?? 0;

        $validated['is_active'] =
            $request->boolean('is_active');

        return $validated;
    }
}