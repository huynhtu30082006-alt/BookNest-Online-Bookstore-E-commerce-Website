<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BestSellerService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BestSellerReportController extends Controller
{
    public function __construct(
        private BestSellerService $bestSellerService
    ) {}

    /**
     * Best-selling books report for a selected date range (default: current month).
     */
    public function index(Request $request)
    {
        $request->merge([
            'start_date' => $request->input('start_date', Carbon::today()->startOfMonth()->toDateString()),
            'end_date'   => $request->input('end_date', Carbon::today()->toDateString()),
            'limit'      => $request->input('limit', 10),
        ]);

        $validated = $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date'   => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'limit'      => ['required', 'integer', 'in:5,10,20,50'],
        ], [
            'start_date.required'     => 'Please select a start date.',
            'end_date.required'       => 'Please select an end date.',
            'start_date.date_format'  => 'Invalid start date.',
            'end_date.date_format'    => 'Invalid end date.',
            'end_date.after_or_equal' => 'End date must be on or after the start date.',
            'limit.in'                => 'Please choose 5, 10, 20 or 50 books.',
        ]);

        $startDate = $validated['start_date'];
        $endDate   = $validated['end_date'];
        $limit     = (int) $validated['limit'];

        $books   = $this->bestSellerService->report($startDate, $endDate, $limit);
        $summary = $this->bestSellerService->summarize($books);

        return view('admin.reports.best-sellers', compact(
            'startDate',
            'endDate',
            'limit',
            'books',
            'summary'
        ));
    }
}
