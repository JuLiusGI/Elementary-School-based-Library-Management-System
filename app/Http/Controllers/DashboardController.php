<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Reservation;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->hasRole('admin', 'librarian')) {
            return $this->adminDashboard();
        }

        return $this->teacherDashboard($user);
    }

    private function adminDashboard()
    {
        // Collection stats
        $totalTitles = Book::count();
        $totalCopies = BookCopy::count();
        $availableCopies = BookCopy::where('status', 'available')->count();
        $borrowedCopies = BookCopy::where('status', 'borrowed')->count();

        // Borrowing stats
        $activeBorrowings = Borrowing::active()->count();
        $overdueBorrowings = Borrowing::overdue()->count();
        $pendingFines = Fine::whereIn('status', ['pending', 'partial'])->sum(DB::raw('amount - amount_paid'));

        // Reservation stats
        $pendingReservations = Reservation::pending()->count();
        $readyReservations = Reservation::ready()->count();

        // Registered students
        $totalStudents = Student::active()->count();

        // Popular books this month
        $popularBooks = Borrowing::select(
            'book_copies.book_id',
            'books.title',
            'books.author',
            DB::raw('COUNT(borrowings.id) as borrow_count'),
        )
            ->join('book_copies', 'borrowings.book_copy_id', '=', 'book_copies.id')
            ->join('books', 'book_copies.book_id', '=', 'books.id')
            ->whereMonth('borrowings.borrowed_at', now()->month)
            ->whereYear('borrowings.borrowed_at', now()->year)
            ->groupBy('book_copies.book_id', 'books.title', 'books.author')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        // Recent activity (last 10 borrowings/returns)
        $recentActivity = Borrowing::with(['bookCopy.book', 'borrowedByUser'])
            ->latest('borrowed_at')
            ->limit(10)
            ->get()
            ->map(function ($borrowing) {
                $borrowerName = match ($borrowing->borrower_type) {
                    'student' => Student::find($borrowing->borrower_id)?->full_name ?? 'Unknown Student',
                    'teacher' => User::find($borrowing->borrower_id)?->name ?? 'Unknown Teacher',
                    default => 'Unknown',
                };

                return (object) [
                    'type' => $borrowing->returned_at ? 'return' : 'borrow',
                    'book_title' => $borrowing->bookCopy?->book?->title ?? 'Unknown',
                    'borrower_name' => $borrowerName,
                    'borrower_type' => $borrowing->borrower_type,
                    'date' => $borrowing->returned_at ?? $borrowing->borrowed_at,
                    'is_overdue' => $borrowing->is_overdue && ! $borrowing->returned_at,
                ];
            });

        return view('dashboard', compact(
            'totalTitles', 'totalCopies', 'availableCopies', 'borrowedCopies',
            'activeBorrowings', 'overdueBorrowings', 'pendingFines',
            'pendingReservations', 'readyReservations', 'totalStudents',
            'popularBooks', 'recentActivity',
        ));
    }

    private function teacherDashboard(User $teacher)
    {
        $myActiveBorrowings = Borrowing::active()
            ->where('borrower_type', 'teacher')
            ->where('borrower_id', $teacher->id)
            ->count();

        $myOverdueBorrowings = Borrowing::overdue()
            ->where('borrower_type', 'teacher')
            ->where('borrower_id', $teacher->id)
            ->count();

        $myTotalBorrowings = Borrowing::where('borrower_type', 'teacher')
            ->where('borrower_id', $teacher->id)
            ->count();

        $myCurrentBooks = Borrowing::with('bookCopy.book')
            ->active()
            ->where('borrower_type', 'teacher')
            ->where('borrower_id', $teacher->id)
            ->latest('borrowed_at')
            ->get();

        return view('dashboard', compact(
            'myActiveBorrowings', 'myOverdueBorrowings', 'myTotalBorrowings', 'myCurrentBooks',
        ));
    }
}
