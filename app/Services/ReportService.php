<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Donation;
use App\Models\Fine;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    // ── Inventory ────────────────────────────────────────────

    public function inventorySummary(): array
    {
        return [
            'total_titles' => Book::count(),
            'total_copies' => BookCopy::count(),
            'available' => BookCopy::where('status', 'available')->count(),
            'borrowed' => BookCopy::where('status', 'borrowed')->count(),
            'reserved' => BookCopy::where('status', 'reserved')->count(),
            'lost' => BookCopy::where('status', 'lost')->count(),
            'damaged' => BookCopy::where('status', 'damaged')->count(),
            'withdrawn' => BookCopy::where('status', 'withdrawn')->count(),
        ];
    }

    public function booksBySubject(): Collection
    {
        return Book::select('categories.name as subject', DB::raw('COUNT(books.id) as count'))
            ->leftJoin('categories', 'books.subject_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->orderByDesc('count')
            ->get();
    }

    public function booksByGradeLevel(): Collection
    {
        return Book::select('categories.name as grade_level', DB::raw('COUNT(books.id) as count'))
            ->leftJoin('categories', 'books.grade_level_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->orderBy('categories.display_order')
            ->get();
    }

    public function booksByCondition(): Collection
    {
        return BookCopy::select('condition', DB::raw('COUNT(*) as count'))
            ->groupBy('condition')
            ->orderByDesc('count')
            ->get();
    }

    public function booksByMaterialType(): Collection
    {
        return Book::select('material_type', DB::raw('COUNT(*) as count'))
            ->groupBy('material_type')
            ->orderByDesc('count')
            ->get();
    }

    public function lostDamagedBooks(): Collection
    {
        return BookCopy::with('book')
            ->whereIn('status', ['lost', 'damaged', 'withdrawn'])
            ->orderByDesc('status_changed_at')
            ->get();
    }

    // ── Circulation ─────────────────────────────────────────

    public function circulationSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Borrowing::query();

        if ($startDate) {
            $query->where('borrowed_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('borrowed_at', '<=', $endDate.' 23:59:59');
        }

        $total = (clone $query)->count();
        $returned = (clone $query)->returned()->count();
        $active = (clone $query)->active()->count();
        $overdue = (clone $query)->overdue()->count();

        $studentLoans = (clone $query)->where('borrower_type', 'student')->count();
        $teacherLoans = (clone $query)->where('borrower_type', 'teacher')->count();
        $personalLoans = (clone $query)->where('loan_type', 'personal')->count();
        $classroomLoans = (clone $query)->where('loan_type', 'classroom')->count();

        return compact(
            'total', 'returned', 'active', 'overdue',
            'studentLoans', 'teacherLoans', 'personalLoans', 'classroomLoans',
        );
    }

    public function monthlyBorrowings(int $year): Collection
    {
        return Borrowing::select(
            DB::raw('MONTH(borrowed_at) as month'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN borrower_type = "student" THEN 1 ELSE 0 END) as students'),
            DB::raw('SUM(CASE WHEN borrower_type = "teacher" THEN 1 ELSE 0 END) as teachers'),
        )
            ->whereYear('borrowed_at', $year)
            ->groupBy(DB::raw('MONTH(borrowed_at)'))
            ->orderBy('month')
            ->get();
    }

    public function topBorrowers(int $limit = 10, ?string $borrowerType = null): Collection
    {
        $query = Borrowing::select('borrower_type', 'borrower_id', DB::raw('COUNT(*) as total_loans'))
            ->groupBy('borrower_type', 'borrower_id')
            ->orderByDesc('total_loans')
            ->limit($limit);

        if ($borrowerType) {
            $query->where('borrower_type', $borrowerType);
        }

        return $query->get()->map(function ($row) {
            $row->borrower_name = match ($row->borrower_type) {
                'student' => Student::find($row->borrower_id)?->full_name ?? 'Unknown Student',
                'teacher' => User::find($row->borrower_id)?->name ?? 'Unknown Teacher',
                default => 'Unknown',
            };

            return $row;
        });
    }

    // ── Popular Books ───────────────────────────────────────

    public function popularBooks(int $limit = 20, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $query = Borrowing::select(
            'book_copies.book_id',
            'books.title',
            'books.author',
            DB::raw('COUNT(borrowings.id) as borrow_count'),
        )
            ->join('book_copies', 'borrowings.book_copy_id', '=', 'book_copies.id')
            ->join('books', 'book_copies.book_id', '=', 'books.id')
            ->groupBy('book_copies.book_id', 'books.title', 'books.author')
            ->orderByDesc('borrow_count')
            ->limit($limit);

        if ($startDate) {
            $query->where('borrowings.borrowed_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('borrowings.borrowed_at', '<=', $endDate.' 23:59:59');
        }

        return $query->get();
    }

    // ── Overdue ─────────────────────────────────────────────

    public function overdueReport(): array
    {
        $currentOverdue = Borrowing::overdue()->count();
        $totalOverdueHistory = Borrowing::where('is_overdue', true)->count();

        $totalFinesCharged = Fine::sum('amount');
        $totalFinesCollected = Fine::where('status', 'paid')->sum('amount');
        $totalFinesWaived = Fine::where('status', 'waived')->sum('amount');
        $totalFinesPending = Fine::whereIn('status', ['pending', 'partial'])->sum(DB::raw('amount - amount_paid'));

        return compact(
            'currentOverdue', 'totalOverdueHistory',
            'totalFinesCharged', 'totalFinesCollected', 'totalFinesWaived', 'totalFinesPending',
        );
    }

    public function frequentOverdueBorrowers(int $limit = 10): Collection
    {
        return Borrowing::select('borrower_type', 'borrower_id', DB::raw('COUNT(*) as overdue_count'))
            ->where('is_overdue', true)
            ->groupBy('borrower_type', 'borrower_id')
            ->orderByDesc('overdue_count')
            ->limit($limit)
            ->get()
            ->map(function ($row) {
                $row->borrower_name = match ($row->borrower_type) {
                    'student' => Student::find($row->borrower_id)?->full_name ?? 'Unknown Student',
                    'teacher' => User::find($row->borrower_id)?->name ?? 'Unknown Teacher',
                    default => 'Unknown',
                };

                return $row;
            });
    }

    // ── Donations ───────────────────────────────────────────

    public function donationsSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Donation::query();

        if ($startDate) {
            $query->where('donation_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('donation_date', '<=', $endDate);
        }

        $totalDonations = (clone $query)->count();
        $totalBooks = (clone $query)->sum('total_books');
        $acknowledged = (clone $query)->where('acknowledgment_sent', true)->count();

        return compact('totalDonations', 'totalBooks', 'acknowledged');
    }

    public function donationsByDonor(?string $startDate = null, ?string $endDate = null): Collection
    {
        $query = Donation::select(
            'donors.name as donor_name',
            'donors.type as donor_type',
            DB::raw('COUNT(donations.id) as donation_count'),
            DB::raw('SUM(donations.total_books) as total_books'),
        )
            ->join('donors', 'donations.donor_id', '=', 'donors.id')
            ->groupBy('donors.name', 'donors.type')
            ->orderByDesc('total_books');

        if ($startDate) {
            $query->where('donation_date', '>=', $startDate);
        }
        if ($endDate) {
            $query->where('donation_date', '<=', $endDate);
        }

        return $query->get();
    }

    // ── Annual ──────────────────────────────────────────────

    public function annualSummary(int $year): array
    {
        $inventory = $this->inventorySummary();

        $yearStart = "{$year}-01-01";
        $yearEnd = "{$year}-12-31";

        $circulation = $this->circulationSummary($yearStart, $yearEnd);
        $donations = $this->donationsSummary($yearStart, $yearEnd);
        $overdue = $this->overdueReport();
        $popular = $this->popularBooks(10, $yearStart, $yearEnd);
        $monthly = $this->monthlyBorrowings($year);

        return compact('inventory', 'circulation', 'donations', 'overdue', 'popular', 'monthly');
    }
}
