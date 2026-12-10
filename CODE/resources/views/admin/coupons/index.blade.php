<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coupon Management - BookNest Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F7FA] font-sans leading-normal tracking-normal">

    <div class="container mx-auto px-4 py-8">

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-[#0F172A]">
                Coupon Management
            </h1>

            <div class="flex items-center gap-3">

                <a href="{{ route('admin.dashboard') }}"
                   class="bg-[#334155] hover:bg-[#1E293B] text-white font-bold py-2 px-4 rounded">
                    Back to Dashboard
                </a>

                <a href="{{ route('admin.coupons.create') }}"
                   class="bg-[#0284C7] hover:bg-[#0369A1] text-white font-bold py-2 px-4 rounded">
                    Add New Coupon
                </a>

            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-[#E0F2FE] border border-[#7DD3FC] text-[#1E3A5F] px-4 py-3 rounded relative mb-4">
                <span class="block sm:inline">
                    {{ session('success') }}
                </span>
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <span class="block sm:inline">
                    {{ session('error') }}
                </span>
            </div>
        @endif

        <!-- Search Form -->
        <form method="GET"
              action="{{ route('admin.coupons.index') }}"
              class="mb-6 flex gap-2">

            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search coupon code..."
                   class="shadow appearance-none border rounded w-full py-2 px-3 text-[#334155] leading-tight focus:outline-none focus:shadow-outline">

            <button type="submit"
                    class="bg-[#64748B] hover:bg-[#334155] text-white font-bold py-2 px-4 rounded">
                Search
            </button>

        </form>

        <!-- Coupons Table -->
        <div class="bg-white shadow-md rounded my-6 overflow-x-auto">

            <table class="min-w-full bg-white">

                <thead>
                    <tr class="bg-[#E2E8F0] text-[#64748B] uppercase text-sm leading-normal">

                        <th class="py-3 px-6 text-left">ID</th>

                        <th class="py-3 px-6 text-left">Code</th>

                        <th class="py-3 px-6 text-left">Discount Value</th>

                        <th class="py-3 px-6 text-left">Min Order Value</th>

                        <th class="py-3 px-6 text-center">Status</th>

                        <th class="py-3 px-6 text-center">Actions</th>

                    </tr>
                </thead>

                <tbody class="text-[#64748B] text-sm font-light">

                    @forelse($coupons as $coupon)

                        <tr class="border-b border-[#E2E8F0] hover:bg-[#F4F7FA]">

                            <!-- ID -->
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                {{ $coupon->id }}
                            </td>

                            <!-- Coupon Code -->
                            <td class="py-3 px-6 text-left font-bold text-[#0284C7]">
                                {{ $coupon->code }}
                            </td>

                            <!-- Discount Value -->
                            <td class="py-3 px-6 text-left">
                                {{ number_format($coupon->discount_value) }} đ
                            </td>

                            <!-- Minimum Order Value -->
                            <td class="py-3 px-6 text-left">
                                {{ number_format($coupon->min_order_value ?? 0) }} đ
                            </td>

                            <!-- Coupon Status -->
                            <td class="py-3 px-6 text-center">

                                <span class="{{ $coupon->is_active
                                    ? 'bg-[#DBEAFE] text-[#1E3A5F]'
                                    : 'bg-red-200 text-red-800' }}
                                    py-1 px-3 rounded-full text-xs font-bold">

                                    {{ $coupon->is_active ? 'Active' : 'Inactive' }}

                                </span>

                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-6 text-center">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- Edit Coupon -->
                                    <a href="{{ route('admin.coupons.edit', $coupon->id) }}"
                                       class="bg-[#0284C7] hover:bg-[#0369A1] text-white px-3 py-1 rounded text-xs">
                                        Edit
                                    </a>

                                    <!-- Deactivate Coupon -->
                                    @if($coupon->is_active)

                                        <form action="{{ route('admin.coupons.destroy', $coupon->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to deactivate this coupon?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                                Deactivate
                                            </button>

                                        </form>

                                    @else

                                        <span class="bg-gray-200 text-gray-500 px-3 py-1 rounded text-xs">
                                            Deactivated
                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="py-4 px-6 text-center text-[#64748B]">
                                No coupons found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $coupons->links('pagination::tailwind') }}
        </div>

    </div>

</body>
</html>