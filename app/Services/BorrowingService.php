<?php

namespace App\Services;

use App\Models\BookCopy;
use App\Models\Borrowing;
use App\Models\SchoolYear;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;

class BorrowingService
{
    public function __construct(
        private FineCalculatorService $fineCalculator,
        private ReservationService $reservationService,
    ) {}

    public function checkout(
        BookCopy $copy,
        string $borrowerType,
        int $borrowerId,
        string $loanType,
        User $processedBy,
    ): Borrowing {
        $this->validateCheckout($copy, $borrowerType, $borrowerId, $loanType);

        $dueDays = $this->getLoanDays($borrowerType, $loanType);
        $currentSchoolYear = SchoolYear::current()->first();

        $borrowing = Borrowing::create([
            'book_copy_id' => $copy->id,
            'borrower_type' => $borrowerType,
            'borrower_id' => $borrowerId,
            'loan_type' => $loanType,
            'borrowed_at' => now(),
            'due_date' => now()->addDays($dueDays)->toDateString(),
            'borrowed_by' => $processedBy->id,
            'school_year_id' => $currentSchoolYear?->id,
        ]);

        $copy->update(['status' => 'borrowed']);

        $book = $copy->book;
        $book->decrement('available_copies');

        return $borrowing;
    }

    public function returnBook(Borrowing $borrowing, User $processedBy): Borrowing
    {
        $overdueDays = $this->fineCalculator->getOverdueDays($borrowing);
        $fineAmount = $this->fineCalculator->isFineEnabled()
            ? $this->fineCalculator->calculateFine($borrowing)
            : 0;

        $borrowing->update([
            'returned_at' => now(),
            'returned_by' => $processedBy->id,
            'is_overdue' => $overdueDays > 0,
            'overdue_days' => $overdueDays,
            'fine_amount' => $fineAmount,
        ]);

        if ($fineAmount > 0) {
            $this->fineCalculator->createFineRecord($borrowing);
        }

        $copy = $borrowing->bookCopy;
        $copy->update(['status' => 'available']);

        $book = $copy->book;
        $book->increment('available_copies');

        // Check if there's a pending reservation for this book
        $reservation = $this->reservationService->checkOnReturn($copy);
        if ($reservation) {
            // checkOnReturn already set copy to 'reserved' and decremented isn't needed
            // but available_copies was incremented above, so decrement it back
            $book->decrement('available_copies');
        }

        return $borrowing->fresh();
    }

    public function validateCheckout(
        BookCopy $copy,
        string $borrowerType,
        int $borrowerId,
        string $loanType,
    ): void {
        if (! $copy->isAvailable()) {
            throw new \RuntimeException('This book copy is not available for borrowing.');
        }

        $blockOnOverdue = Setting::get('block_on_overdue', true);
        if ($blockOnOverdue && $this->hasOverdueBooks($borrowerType, $borrowerId)) {
            throw new \RuntimeException('Borrower has overdue books. Please return them first.');
        }

        $maxBooks = $this->getMaxBooks($borrowerType, $loanType);
        $activeCount = $this->getActiveLoanCount($borrowerType, $borrowerId, $loanType);
        if ($activeCount >= $maxBooks) {
            throw new \RuntimeException("Borrowing limit reached ({$maxBooks} books maximum).");
        }
    }

    public function hasOverdueBooks(string $borrowerType, int $borrowerId): bool
    {
        return Borrowing::where('borrower_type', $borrowerType)
            ->where('borrower_id', $borrowerId)
            ->active()
            ->where('due_date', '<', now()->toDateString())
            ->exists();
    }

    public function getActiveLoanCount(string $borrowerType, int $borrowerId, ?string $loanType = null): int
    {
        $query = Borrowing::where('borrower_type', $borrowerType)
            ->where('borrower_id', $borrowerId)
            ->active();

        if ($loanType) {
            $query->where('loan_type', $loanType);
        }

        return $query->count();
    }

    public function getLoanDays(string $borrowerType, string $loanType): int
    {
        if ($borrowerType === 'student') {
            return Setting::get('student_loan_days', 3);
        }

        if ($loanType === 'classroom') {
            return Setting::get('classroom_loan_days', 30);
        }

        return Setting::get('teacher_loan_days', 7);
    }

    public function getMaxBooks(string $borrowerType, string $loanType): int
    {
        if ($borrowerType === 'student') {
            return Setting::get('student_max_books', 1);
        }

        if ($loanType === 'classroom') {
            return Setting::get('classroom_max_books', 10);
        }

        return Setting::get('teacher_max_books', 3);
    }

    public function getBorrowerName(Borrowing $borrowing): string
    {
        return match ($borrowing->borrower_type) {
            'student' => Student::find($borrowing->borrower_id)?->full_name ?? 'Unknown Student',
            'teacher' => User::find($borrowing->borrower_id)?->name ?? 'Unknown Teacher',
            default => 'Unknown',
        };
    }
}
