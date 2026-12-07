<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Details - BookNest Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F4F7FA] font-sans leading-normal tracking-normal">
    <div class="container mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-[#0F172A]">
                Customer Details: {{ $customer->name }}
            </h1>

            <a href="{{ route('admin.customers.index') }}"
               class="bg-[#64748B] hover:bg-[#334155] text-white font-bold py-2 px-4 rounded">
                Back to List
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Customer Info Card -->
        <div class="bg-white shadow-md rounded p-6 mb-6">
            <h2 class="text-lg font-bold text-[#334155] mb-4">
                Account Information
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                <div>
                    <span class="font-semibold">Full Name:</span>
                    {{ $customer->name }}
                </div>

                <div>
                    <span class="font-semibold">Email:</span>
                    {{ $customer->email }}
                </div>

                <div>
                    <span class="font-semibold">Phone:</span>
                    {{ $customer->phone ?: 'N/A' }}
                </div>

                <div>
                    <span class="font-semibold">Address:</span>
                    {{ $customer->address ?: 'N/A' }}
                </div>

                <div>
                    <span class="font-semibold">Joined Date:</span>
                    {{ $customer->created_at ? $customer->created_at->format('d/m/Y H:i') : 'N/A' }}
                </div>

                <div>
                    <span class="font-semibold">Total Orders:</span>
                    {{ $customer->orders->count() }}
                </div>

                <!-- Account Status -->
                <div>
                    <span class="font-semibold">Account Status:</span>

                    @if($customer->isActive())
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded text-xs font-semibold">
                            Active
                        </span>
                    @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded text-xs font-semibold">
                            Locked
                        </span>
                    @endif
                </div>
            </div>

            <!-- Lock / Unlock Account -->
            <div class="mt-6 pt-4 border-t">
                <form method="POST"
                      action="{{ route('admin.customers.update-status', $customer->id) }}"
                      onsubmit="return confirm('Are you sure you want to {{ $customer->isActive() ? 'lock' : 'unlock' }} this account?');">

                    @csrf
                    @method('PATCH')

                    <input type="hidden"
                           name="is_active"
                           value="{{ $customer->isActive() ? 0 : 1 }}">

                    @if($customer->isActive())
                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Lock Account
                        </button>
                    @else
                        <button type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                            Unlock Account
                        </button>
                    @endif

                </form>

                <p class="text-xs text-[#64748B] mt-2">
                    @if($customer->isActive())
                        Locking this account will prevent the customer from logging in.
                    @else
                        This account is currently locked. Unlock it to restore customer access.
                    @endif
                </p>
            </div>
        </div>

        <!-- Order History -->
        <h2 class="text-xl font-bold text-[#0F172A] mb-4">
            Order History
        </h2>

        <div class="bg-white shadow-md rounded overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="bg-[#E2E8F0] text-[#64748B] uppercase text-sm leading-normal">
                        <th class="py-3 px-6 text-left">Order ID</th>
                        <th class="py-3 px-6 text-left">Date</th>
                        <th class="py-3 px-6 text-center">Status</th>
                        <th class="py-3 px-6 text-right">Total Price</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="text-[#64748B] text-sm font-light">
                    @forelse($customer->orders as $order)
                        <tr class="border-b border-[#E2E8F0] hover:bg-[#F4F7FA]">

                            <td class="py-3 px-6 text-left whitespace-nowrap font-medium">
                                #{{ $order->id }}
                            </td>

                            <td class="py-3 px-6 text-left">
                                {{ $order->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="py-3 px-6 text-center">
                                <span class="px-2 py-1 rounded text-xs font-bold
                                    @if($order->status === 'Completed') bg-green-100 text-green-800
                                    @elseif($order->status === 'Shipping') bg-sky-100 text-sky-800
                                    @elseif($order->status === 'Confirmed') bg-blue-100 text-blue-800
                                    @elseif($order->status === 'Cancelled') bg-red-200 text-red-800
                                    @else bg-amber-100 text-amber-800 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>

                            <td class="py-3 px-6 text-right font-bold">
                                {{ number_format($order->total_price) }} đ
                            </td>

                            <td class="py-3 px-6 text-center">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                   class="bg-[#0284C7] hover:bg-[#0369A1] text-white px-3 py-1 rounded text-xs">
                                    View Order
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-6 text-center text-[#64748B]">
                                This customer has no orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>