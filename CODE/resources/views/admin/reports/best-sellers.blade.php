<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Best-Selling Books - BookNest Admin</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4F7FA] font-sans leading-normal tracking-normal">

    <div class="container mx-auto px-4 py-8">

        <!-- Page Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#0F172A]">Best-Selling Books</h1>
                <p class="text-sm text-[#64748B] mt-1">
                    Books ranked by units sold within a selected date range.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.reports.revenue') }}"
                   class="bg-[#64748B] hover:bg-[#475569] text-white font-bold py-2 px-4 rounded">
                    Revenue Report
                </a>
                <a href="{{ route('admin.dashboard') }}"
                   class="bg-[#334155] hover:bg-[#1E293B] text-white font-bold py-2 px-4 rounded">
                    Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Filter -->
        <div class="bg-white shadow-md rounded p-6 mb-6">
            <h2 class="text-lg font-bold text-[#334155] mb-4">Report Period</h2>

            <form method="GET" action="{{ route('admin.reports.best-sellers') }}"
                  class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

                <div>
                    <label for="start_date" class="block text-sm font-semibold text-[#334155] mb-2">From Date</label>
                    <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $startDate) }}"
                           required class="border rounded w-full py-2 px-3 text-[#334155]">
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-semibold text-[#334155] mb-2">To Date</label>
                    <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $endDate) }}"
                           required class="border rounded w-full py-2 px-3 text-[#334155]">
                </div>

                <div>
                    <label for="limit" class="block text-sm font-semibold text-[#334155] mb-2">Show top</label>
                    <select id="limit" name="limit" class="border rounded w-full py-2 px-3 text-[#334155]">
                        @foreach([5, 10, 20, 50] as $option)
                            <option value="{{ $option }}" {{ (int) old('limit', $limit) === $option ? 'selected' : '' }}>
                                {{ $option }} books
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit"
                        class="bg-[#0284C7] hover:bg-[#0369A1] text-white font-bold py-2 px-4 rounded">
                    Generate Report
                </button>

                <a href="{{ route('admin.reports.best-sellers') }}"
                   class="bg-[#64748B] hover:bg-[#475569] text-white text-center font-bold py-2 px-4 rounded">
                    Reset
                </a>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white shadow-md rounded p-6 border-l-4 border-[#0284C7]">
                <p class="text-sm font-semibold text-[#64748B] uppercase">Titles Listed</p>
                <p class="text-3xl font-bold text-[#0F172A] mt-2">{{ number_format($summary['total_titles']) }}</p>
                <p class="text-xs text-[#64748B] mt-2">Books in the ranking below</p>
            </div>

            <div class="bg-white shadow-md rounded p-6 border-l-4 border-green-500">
                <p class="text-sm font-semibold text-[#64748B] uppercase">Units Sold</p>
                <p class="text-3xl font-bold text-green-700 mt-2">{{ number_format($summary['total_units']) }}</p>
                <p class="text-xs text-[#64748B] mt-2">Total quantity of the listed books</p>
            </div>

            <div class="bg-white shadow-md rounded p-6 border-l-4 border-amber-500">
                <p class="text-sm font-semibold text-[#64748B] uppercase">Sales Value</p>
                <p class="text-3xl font-bold text-[#0284C7] mt-2">{{ \App\Support\Money::vnd($summary['total_sales']) }}</p>
                <p class="text-xs text-[#64748B] mt-2">Unit price × quantity, before coupons and delivery fee</p>
            </div>
        </div>

        <div class="bg-[#E0F2FE] border border-[#7DD3FC] text-[#1E3A5F] px-4 py-3 rounded mb-6 text-sm">
            <strong>How books are counted:</strong> every order except <em>Cancelled</em> orders is included,
            grouped by order creation date. Ranking is by units sold.
        </div>

        <!-- Ranking table -->
        <div class="bg-white shadow-md rounded overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="bg-[#E2E8F0] text-[#475569] uppercase text-xs leading-normal">
                        <th class="py-3 px-6 text-left">Rank</th>
                        <th class="py-3 px-6 text-left">Book</th>
                        <th class="py-3 px-6 text-left">Author</th>
                        <th class="py-3 px-6 text-center">Units Sold</th>
                        <th class="py-3 px-6 text-right">Sales Value</th>
                    </tr>
                </thead>

                <tbody class="text-[#64748B] text-sm">
                    @forelse($books as $index => $book)
                        <tr class="border-b border-[#E2E8F0] hover:bg-[#F4F7FA]">
                            <td class="py-3 px-6 text-left font-bold text-[#0F172A]">#{{ $index + 1 }}</td>
                            <td class="py-3 px-6 text-left font-semibold text-[#334155]">{{ $book->name }}</td>
                            <td class="py-3 px-6 text-left">{{ $book->author }}</td>
                            <td class="py-3 px-6 text-center">{{ number_format($book->units_sold) }}</td>
                            <td class="py-3 px-6 text-right font-semibold text-[#0284C7]">
                                {{ \App\Support\Money::vnd($book->sales) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 px-6 text-center text-[#64748B]">
                                No books were sold in the selected period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
