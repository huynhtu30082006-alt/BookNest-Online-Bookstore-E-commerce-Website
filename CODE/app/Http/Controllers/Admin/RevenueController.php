<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RevenueService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Carbon\CarbonPeriod;

class RevenueController extends Controller
{
    public function __construct(
        private RevenueService $revenueService
    ) {}

    /**
     * Display revenue report within a selected date range.
     */
    public function index(Request $request)
    {
        // Default date range: current month
        $startDate = $request->input(
            'start_date',
            Carbon::today()->startOfMonth()->toDateString()
        );

        $endDate = $request->input(
            'end_date',
            Carbon::today()->toDateString()
        );

        // Validate the selected date range
        $request->merge([
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        $validated = $request->validate([
            'start_date' => [
                'required',
                'date_format:Y-m-d',
            ],
            'end_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ], [
            'start_date.required' => 'Please select a start date.',
            'end_date.required' => 'Please select an end date.',
            'start_date.date_format' => 'Invalid start date.',
            'end_date.date_format' => 'Invalid end date.',
            'end_date.after_or_equal' =>
                'End date must be on or after the start date.',
        ]);

        $startDate = $validated['start_date'];
        $endDate = $validated['end_date'];

        // Get daily revenue statistics
        $reports = $this->revenueService->daily(
            $startDate,
            $endDate
        );

        // Calculate summary statistics
        $summary = $this->revenueService->summarize($reports);

        // Prepare chart data
        $byDate = $reports->keyBy(fn ($r) => Carbon::parse($r->report_date)->toDateString());
        if (Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) <= 92) {
            // Short range: one bar per day, empty days show 0
            $chartLabels = [];
            $chartData   = [];
            foreach (CarbonPeriod::create($startDate, $endDate) as $day) {
                $chartLabels[] = $day->format('d/m');
                $chartData[]   = (int) ($byDate->get($day->toDateString())?->revenue ?? 0);
            }
        } else {
            // Long range: only days that have sales, so the chart stays readable
            $chartLabels = $reports->map(fn ($r) => Carbon::parse($r->report_date)->format('d/m/Y'))->values()->toArray();
            $chartData   = $reports->map(fn ($r) => (int) $r->revenue)->values()->toArray();
        }

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'reports',
            'summary',
            'chartLabels',
            'chartData'
        ));
    }
}