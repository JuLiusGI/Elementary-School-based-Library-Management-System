<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;

class ReservationService
{
    public function isEnabled(): bool
    {
        return Setting::get('reservation_enabled', true);
    }

    public function create(
        Book $book,
        string $borrowerType,
        int $borrowerId,
        User $createdBy,
    ): Reservation {
        $this->validateReservation($book, $borrowerType, $borrowerId);

        return Reservation::create([
            'book_id' => $book->id,
            'borrower_type' => $borrowerType,
            'borrower_id' => $borrowerId,
            'reserved_at' => now(),
            'status' => 'pending',
            'created_by' => $createdBy->id,
        ]);
    }

    public function validateReservation(Book $book, string $borrowerType, int $borrowerId): void
    {
        if (! $this->isEnabled()) {
            throw new \RuntimeException('Reservations are currently disabled.');
        }

        $existingReservation = Reservation::where('book_id', $book->id)
            ->where('borrower_type', $borrowerType)
            ->where('borrower_id', $borrowerId)
            ->whereIn('status', ['pending', 'ready'])
            ->exists();

        if ($existingReservation) {
            throw new \RuntimeException('You already have an active reservation for this book.');
        }

        $activeReservationCount = Reservation::where('book_id', $book->id)
            ->whereIn('status', ['pending', 'ready'])
            ->count();

        if ($activeReservationCount >= 1) {
            throw new \RuntimeException('This book already has a pending reservation.');
        }

        if ($book->available_copies > 0) {
            throw new \RuntimeException('This book has available copies. Please borrow it directly instead of reserving.');
        }
    }

    public function cancel(Reservation $reservation, string $reason = 'Cancelled by staff'): Reservation
    {
        if (! in_array($reservation->status, ['pending', 'ready'])) {
            throw new \RuntimeException('Only pending or ready reservations can be cancelled.');
        }

        if ($reservation->status === 'ready') {
            $this->releaseReservedCopy($reservation);
        }

        $reservation->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancel_reason' => $reason,
        ]);

        return $reservation->fresh();
    }

    public function fulfill(Reservation $reservation): Reservation
    {
        if ($reservation->status !== 'ready') {
            throw new \RuntimeException('Only ready reservations can be fulfilled.');
        }

        $this->releaseReservedCopy($reservation);

        $reservation->update([
            'status' => 'fulfilled',
            'fulfilled_at' => now(),
        ]);

        return $reservation->fresh();
    }

    public function checkOnReturn(BookCopy $copy): ?Reservation
    {
        if (! $this->isEnabled()) {
            return null;
        }

        $reservation = Reservation::where('book_id', $copy->book_id)
            ->pending()
            ->orderBy('reserved_at')
            ->first();

        if (! $reservation) {
            return null;
        }

        $holdDays = Setting::get('reservation_hold_days', 2);

        $copy->update(['status' => 'reserved']);

        $reservation->update([
            'status' => 'ready',
            'notified_at' => now(),
            'expires_at' => now()->addDays($holdDays),
        ]);

        return $reservation->fresh();
    }

    public function expireReadyReservations(): int
    {
        $expired = Reservation::ready()
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;

        foreach ($expired as $reservation) {
            $this->releaseReservedCopy($reservation);

            $reservation->update([
                'status' => 'expired',
                'cancelled_at' => now(),
                'cancel_reason' => 'Reservation expired — not picked up within hold period.',
            ]);

            $count++;
        }

        return $count;
    }

    public function getBorrowerName(Reservation $reservation): string
    {
        return match ($reservation->borrower_type) {
            'student' => Student::find($reservation->borrower_id)?->full_name ?? 'Unknown Student',
            'teacher' => User::find($reservation->borrower_id)?->name ?? 'Unknown Teacher',
            default => 'Unknown',
        };
    }

    public function getActiveReservation(Book $book): ?Reservation
    {
        return Reservation::where('book_id', $book->id)
            ->whereIn('status', ['pending', 'ready'])
            ->first();
    }

    private function releaseReservedCopy(Reservation $reservation): void
    {
        $reservedCopy = BookCopy::where('book_id', $reservation->book_id)
            ->where('status', 'reserved')
            ->first();

        if ($reservedCopy) {
            $reservedCopy->update(['status' => 'available']);

            $book = $reservedCopy->book;
            $book->increment('available_copies');
        }
    }
}
