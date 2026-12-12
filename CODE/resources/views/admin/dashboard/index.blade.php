@extends('layouts.app')

@section('content')
@include('partials.admin-nav')

<div class="container-fluid px-4">
    <h1 class="mt-4">Dashboard & Sales Report</h1>

    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">BookNest System Overview</li>
    </ol>

    <!-- Overview Statistics Cards -->
    <div class="row">

        <!-- Total Revenue -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">Total Revenue</div>
                <div class="card-footer">
                    <span class="fs-4 fw-bold">
                        {{ number_format($totalRevenue) }} đ
                    </span>
                    <div class="small">Completed and paid orders</div>
                </div>
            </div>
        </div>

        <!-- Total Orders -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white mb-4">
                <div class="card-body">Total Orders</div>
                <div class="card-footer">
                    <span class="fs-4 fw-bold">
                        {{ number_format($totalOrders) }}
                    </span>
                    <div class="small">All order statuses</div>
                </div>
            </div>
        </div>

        <!-- Total Customers -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white mb-4">
                <div class="card-body">Total Customers</div>
                <div class="card-footer">
                    <span class="fs-4 fw-bold">
                        {{ number_format($totalCustomers) }}
                    </span>
                    <div class="small">Registered customers</div>
                </div>
            </div>
        </div>

        <!-- Total Books -->
        <div class="col-xl-3 col-md-6">
            <div class="card bg-bn-navy text-white mb-4">
                <div class="card-body">Total Books</div>
                <div class="card-footer">
                    <span class="fs-4 fw-bold">
                        {{ number_format($totalProducts) }}
                    </span>
                    <div class="small">Book products in the system</div>
                </div>
            </div>
        </div>

    </div>

    <!-- Sales Summary: H4 -->
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                <i class="fas fa-chart-bar me-1"></i>
                Sales Summary
            </span>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.reports.best-sellers') }}" class="btn btn-outline-primary btn-sm">Best Sellers</a>
                <a href="{{ route('admin.reports.revenue') }}" class="btn btn-primary btn-sm">View Revenue Report</a>
            </div>
        </div>

        <div class="card-body">

            <p class="text-muted small mb-3">
                Sales statistics include only completed and paid orders,
                grouped by order creation date.
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead>
                        <tr>
                            <th>Period</th>
                            <th>Date Range</th>
                            <th class="text-center">Orders</th>
                            <th class="text-center">Books Sold</th>
                            <th class="text-end">Revenue</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($salesSummary as $period)
                            <tr>
                                <td class="fw-bold">
                                    {{ $period['label'] }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($period['start_date'])->format('d/m/Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($period['end_date'])->format('d/m/Y') }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($period['summary']['total_orders']) }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($period['summary']['total_books']) }}
                                </td>

                                <td class="text-end fw-bold text-success">
                                    {{ number_format($period['summary']['total_revenue']) }} đ
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.reports.revenue', [
                                        'start_date' => $period['start_date'],
                                        'end_date' => $period['end_date']
                                    ]) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        View Details
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

            <div class="alert alert-light border small mb-0">
                <strong>Revenue Calculation:</strong>
                Only completed and paid orders are included.
                Revenue equals the subtotal after discount plus the delivery fee.
                Weekly statistics start on Monday.
            </div>

        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card mb-4">

        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                <i class="fas fa-table me-1"></i>
                Recent Orders
            </span>

            <a href="{{ route('admin.orders.index') }}"
               class="btn btn-outline-primary btn-sm">
                View All Orders
            </a>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th class="text-end">Total Amount</th>
                            <th class="text-center">Status</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>

                                <td class="fw-bold">
                                    #{{ $order->id }}
                                </td>

                                <td>
                                    {{ $order->guest_name ?? $order->user?->name ?? 'Guest' }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($order->total_price) }} đ
                                </td>

                                <td class="text-center">
                                    <span class="badge
                                        @if($order->status === 'Completed')
                                            bg-success
                                        @elseif($order->status === 'Cancelled')
                                            bg-danger
                                        @elseif($order->status === 'Shipping')
                                            bg-info
                                        @elseif($order->status === 'Confirmed')
                                            bg-primary
                                        @elseif($order->status === 'Pending')
                                            bg-warning text-dark
                                        @else
                                            bg-secondary
                                        @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="btn btn-outline-primary btn-sm">
                                        View
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-3">
                {{ $recentOrders->links() }}
            </div>

        </div>
    </div>

</div>

@endsection