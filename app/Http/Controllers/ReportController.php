<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(
        private ReportService $reportService,
    ) {}

    public function index()
    {
        return view('reports.index');
    }

    public function inventory()
    {
        $summary = $this->reportService->inventorySummary();
        $bySubject = $this->reportService->booksBySubject();
        $byGradeLevel = $this->reportService->booksByGradeLevel();
        $byCondition = $this->reportService->booksByCondition();
        $byMaterialType = $this->reportService->booksByMaterialType();
        $lostDamaged = $this->reportService->lostDamagedBooks();

        return view('reports.inventory', compact(
            'summary', 'bySubject', 'byGradeLevel', 'byCondition', 'byMaterialType', 'lostDamaged',
        ));
    }

    public function circulation(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $year = (int) $request->input('year', now()->year);

        $summary = $this->reportService->circulationSummary($startDate, $endDate);
        $monthly = $this->reportService->monthlyBorrowings($year);
        $topBorrowers = $this->reportService->topBorrowers(10);

        return view('reports.circulation', compact('summary', 'monthly', 'topBorrowers', 'year', 'startDate', 'endDate'));
    }

    public function overdue()
    {
        $summary = $this->reportService->overdueReport();
        $frequentOffenders = $this->reportService->frequentOverdueBorrowers(10);

        return view('reports.overdue', compact('summary', 'frequentOffenders'));
    }

    public function popular(Request $request)
    {
        $limit = (int) $request->input('limit', 20);
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $books = $this->reportService->popularBooks($limit, $startDate, $endDate);

        return view('reports.popular', compact('books', 'limit', 'startDate', 'endDate'));
    }

    public function donations(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $summary = $this->reportService->donationsSummary($startDate, $endDate);
        $byDonor = $this->reportService->donationsByDonor($startDate, $endDate);

        return view('reports.donations', compact('summary', 'byDonor', 'startDate', 'endDate'));
    }

    public function annual(Request $request)
    {
        $year = (int) $request->input('year', now()->year);
        $data = $this->reportService->annualSummary($year);

        return view('reports.annual', compact('data', 'year'));
    }
}
