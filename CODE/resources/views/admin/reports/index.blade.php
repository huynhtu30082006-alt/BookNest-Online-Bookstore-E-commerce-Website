<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue Report - BookNest Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>
</head>

<body class="bg-[#F4F7FA] font-sans leading-normal tracking-normal">

    <div class="container mx-auto px-4 py-8">

        <!-- Page Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">
                    Revenue Report
                </h1>

                <p class="text-sm text-[#64748B] mt-1">
                    View sales performance within a selected date range.
                </p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="bg-[#334155] hover:bg-[#1E293B] text-white font-bold py-2 px-4 rounded">
                Back to Dashboard
            </a>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Date Filter -->
        <div class="bg-white shadow-md rounded p-6 mb-6">

            <h2 class="text-lg font-bold text-[#334155] mb-4">
                Report Period
            </h2>

            <form method="GET"
                  action="{{ route('admin.reports.revenue') }}"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

                <div>
                    <label for="start_date"
                           class="block text-sm font-semibold text-[#334155] mb-2">
                        From Date
                    </label>

                    <input type="date"
                           id="start_date"
                           name="start_date"
                           value="{{ old('start_date', $startDate) }}"
                           required
                           class="border rounded w-full py-2 px-3 text-[#334155]">
                </div>

                <div>
                    <label for="end_date"
                           class="block text-sm font-semibold text-[#334155] mb-2">
                        To Date
                    </label>

                    <input type="date"
                           id="end_date"
                           name="end_date"
                           value="{{ old('end_date', $endDate) }}"
                           required
                           class="border rounded w-full py-2 px-3 text-[#334155]">
                </div>

                <button type="submit"
                        class="bg-[#0284C7] hover:bg-[#0369A1] text-white font-bold py-2 px-4 rounded">
                    Generate Report
                </button>

                <a href="{{ route('admin.reports.revenue') }}"
                   class="bg-[#64748B] hover:bg-[#475569] text-white text-center font-bold py-2 px-4 rounded">
                    Reset
                </a>

            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

            <!-- Total Orders -->
            <div class="bg-white shadow-md rounded p-6 border-l-4 border-[#0284C7]">
                <p class="text-sm font-semibold text-[#64748B] uppercase">
                    Total Orders
                </p>

                <p class="text-3xl font-bold text-[#0F172A] mt-2">
                    {{ number_format($summary['total_orders']) }}
                </p>

                <p class="text-xs text-[#64748B] mt-2">
                    Completed and paid orders
                </p>
            </div>

            <!-- Books Sold -->
            <div class="bg-white shadow-md rounded p-6 border-l-4 border-green-500">
                <p class="text-sm font-semibold text-[#64748B] uppercase">
                    Books Sold
                </p>

                <p class="text-3xl font-bold text-green-700 mt-2">
                    {{ number_format($summary['total_books']) }}
                </p>

                <p class="text-xs text-[#64748B] mt-2">
                    Total quantity of books sold
                </p>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white shadow-md rounded p-6 border-l-4 border-amber-500">
                <p class="text-sm font-semibold text-[#64748B] uppercase">
                    Total Revenue
                </p>

                <p class="text-3xl font-bold text-[#0284C7] mt-2">
                    {{ number_format($summary['total_revenue']) }} đ
                </p>

                <p class="text-xs text-[#64748B] mt-2">
                    After discounts, including delivery fees
                </p>
            </div>

        </div>

        <!-- Revenue Definition -->
        <div class="bg-sky-50 border border-sky-200 rounded p-4 mb-6 text-sm text-[#334155]">
            <strong>Revenue Calculation:</strong>
            Only completed and paid orders are included.
            Revenue equals the subtotal after discount plus the delivery fee.
            The report is grouped by order creation date.
        </div>

        <!-- Revenue Chart -->
        <div class="bg-white shadow-md rounded p-6 mb-6">

            <h2 class="text-lg font-bold text-[#334155] mb-4">
                Daily Revenue Chart
            </h2>

            @if($reports->isNotEmpty())

                <div class="relative h-80">
                    <canvas id="revenueChart"></canvas>
                </div>

            @else

                <div class="py-12 text-center text-[#64748B]">
                    No revenue data available for the selected period.
                </div>

            @endif

        </div>

        <!-- Revenue Report Table -->
        <div class="bg-white shadow-md rounded overflow-x-auto mb-6">

            <div class="p-6 border-b">
                <h2 class="text-lg font-bold text-[#334155]">
                    Daily Revenue Summary
                </h2>
            </div>

            <table class="min-w-full bg-white">

                <thead>
                    <tr class="bg-[#E2E8F0] text-[#64748B] uppercase text-sm leading-normal">

                        <th class="py-3 px-6 text-left">
                            Date
                        </th>

                        <th class="py-3 px-6 text-center">
                            Total Orders
                        </th>

                        <th class="py-3 px-6 text-center">
                            Books Sold
                        </th>

                        <th class="py-3 px-6 text-right">
                            Revenue
                        </th>

                    </tr>
                </thead>

                <tbody class="text-[#64748B] text-sm">

                    @forelse($reports as $report)

                        <tr class="border-b border-[#E2E8F0] hover:bg-[#F4F7FA]">

                            <td class="py-3 px-6 text-left">
                                {{ \Carbon\Carbon::parse($report->report_date)->format('d/m/Y') }}
                            </td>

                            <td class="py-3 px-6 text-center">
                                {{ number_format($report->total_orders) }}
                            </td>

                            <td class="py-3 px-6 text-center">
                                {{ number_format($report->total_books) }}
                            </td>

                            <td class="py-3 px-6 text-right font-semibold text-[#0284C7]">
                                {{ number_format($report->revenue) }} đ
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="py-6 px-6 text-center text-[#64748B]">
                                No revenue records found for the selected period.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                <tfoot>
                    <tr class="bg-[#F1F5F9] font-bold text-[#0F172A]">

                        <td class="py-4 px-6 text-left">
                            Total
                        </td>

                        <td class="py-4 px-6 text-center">
                            {{ number_format($summary['total_orders']) }}
                        </td>

                        <td class="py-4 px-6 text-center">
                            {{ number_format($summary['total_books']) }}
                        </td>

                        <td class="py-4 px-6 text-right text-[#0284C7]">
                            {{ number_format($summary['total_revenue']) }} đ
                        </td>

                    </tr>
                </tfoot>

            </table>

        </div>

    </div>

    <!-- Chart.js -->
    @if($reports->isNotEmpty())

        <script>
            const chartLabels = @json($chartLabels);
            const chartData = @json($chartData);

            const canvas = document.getElementById('revenueChart');

            if (canvas && typeof Chart !== 'undefined') {

                new Chart(canvas, {
                    type: 'bar',

                    data: {
                        labels: chartLabels,

                        datasets: [{
                            label: 'Daily Revenue',
                            data: chartData,
                            backgroundColor: '#0284C7',
                            borderColor: '#0369A1',
                            borderWidth: 1,
                            borderRadius: 5
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: true
                            },

                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return new Intl.NumberFormat('vi-VN')
                                            .format(context.parsed.y) + ' đ';
                                    }
                                }
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true,

                                ticks: {
                                    callback: function(value) {
                                        return new Intl.NumberFormat('vi-VN')
                                            .format(value) + ' đ';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        </script>

    @endif

</body>
</html>