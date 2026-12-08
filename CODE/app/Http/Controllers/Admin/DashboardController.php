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

        $totalRevenue = $this->revenueService
            ->totalRevenue();

        $totalCustomers = User::where('role', 'customer')
            ->count();

        $totalProducts = Product::count();

        // 2. Define report periods
        $today = CarbonImmutable::today();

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
            'salesSummary',
            'recentOrders'
        ));
    }
}