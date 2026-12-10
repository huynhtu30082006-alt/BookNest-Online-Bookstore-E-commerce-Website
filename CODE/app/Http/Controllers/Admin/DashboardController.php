<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use App\Services\RevenueService;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        private RevenueService $revenueService
    ) {}

    public function index(Request $request)
    {
        // 1. Overall system statistics
        $totalOrders = Order::count();
<<<<<<< HEAD

        // Calculate total revenue (accepting both 'Completed' or lower case 'completed', excluding 'Cancelled')
        $totalRevenue = Order::where('status', '!=', 'Cancelled')
            ->selectRaw('SUM(subtotal - discount + delivery_fee) as total')
            ->value('total') ?? 0;
=======
>>>>>>> origin/develop

        $totalRevenue = $this->revenueService
            ->totalRevenue();

        $totalCustomers = User::where('role', 'customer')
            ->count();

        $totalProducts = Product::count();

<<<<<<< HEAD
        // 2. Get monthly revenue statistics for the current year (SQLite & PostgreSQL compatible)
        $monthExpression = DB::connection()->getDriverName() === 'sqlite'
            ? "CAST(strftime('%m', created_at) AS INTEGER)"
            : 'EXTRACT(MONTH FROM created_at)';

        $monthlyRevenue = Order::select(
                DB::raw('SUM(subtotal - discount + delivery_fee) as revenue'),
                DB::raw("{$monthExpression} as month")
            )
            ->where('status', '!=', 'Cancelled')
            ->whereYear('created_at', date('Y'))
            ->groupBy(DB::raw($monthExpression))
            ->pluck('revenue', 'month');
=======
        // 2. Define report periods
        $today = CarbonImmutable::today();
>>>>>>> origin/develop

        $todayDate = $today->toDateString();

        $weekStart = $today
            ->startOfWeek(CarbonInterface::MONDAY)
            ->toDateString();

        $monthStart = $today
            ->startOfMonth()
            ->toDateString();

        // 3. Daily sales summary
        $dailySummary = $this->revenueService
            ->summaryForPeriod($todayDate, $todayDate);

        // 4. Weekly sales summary
        $weeklySummary = $this->revenueService
            ->summaryForPeriod($weekStart, $todayDate);

        // 5. Monthly sales summary
        $monthlySummary = $this->revenueService
            ->summaryForPeriod($monthStart, $todayDate);

        // 6. Prepare sales summary for the dashboard
        $salesSummary = [
            [
                'label' => 'Today',
                'start_date' => $todayDate,
                'end_date' => $todayDate,
                'summary' => $dailySummary,
            ],
            [
                'label' => 'This Week',
                'start_date' => $weekStart,
                'end_date' => $todayDate,
                'summary' => $weeklySummary,
            ],
            [
                'label' => 'This Month',
                'start_date' => $monthStart,
                'end_date' => $todayDate,
                'summary' => $monthlySummary,
            ],
        ];

        // 7. Get recent orders
        $recentOrders = Order::with('user')
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('admin.dashboard.index', compact(
            'totalOrders',
            'totalRevenue',
            'totalCustomers',
            'totalProducts',
<<<<<<< HEAD
            'chartData',
=======
            'salesSummary',
>>>>>>> origin/develop
            'recentOrders'
        ));
    }
}