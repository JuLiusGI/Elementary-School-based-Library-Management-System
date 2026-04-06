<?php

namespace App\Services;

use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Setting;

class FineCalculatorService
{
    public function calculateFine(Borrowing $borrowing): float
    {
        $overdueDays = $this->getOverdueDays($borrowing);

        if ($overdueDays <= 0) {
            return 0;
        }

        $finePerDay = Setting::get('fine_per_day', 5.00);

        return round($overdueDays * $finePerDay, 2);
    }

    public function getOverdueDays(Borrowing $borrowing): int
    {
        $endDate = $borrowing->returned_at ?? now();

        if ($borrowing->due_date->greaterThanOrEqualTo($endDate->startOfDay())) {
            return 0;
        }

        return (int) $borrowing->due_date->diffInDays($endDate->startOfDay());
    }

    public function isFineEnabled(): bool
    {
        return Setting::get('fine_enabled', true);
    }

    public function createFineRecord(Borrowing $borrowing, string $reason = 'overdue'): ?Fine
    {
        if (! $this->isFineEnabled()) {
            return null;
        }

        $amount = $this->calculateFine($borrowing);

        if ($amount <= 0) {
            return null;
        }

        return Fine::create([
            'borrowing_id' => $borrowing->id,
            'amount' => $amount,
            'reason' => $reason,
            'status' => 'pending',
        ]);
    }

    public function recordPayment(Fine $fine, float $amount, int $receivedBy): Fine
    {
        $newAmountPaid = (float) $fine->amount_paid + $amount;
        $fullyPaid = $newAmountPaid >= (float) $fine->amount;

        $fine->update([
            'amount_paid' => min($newAmountPaid, (float) $fine->amount),
            'status' => $fullyPaid ? 'paid' : 'partial',
            'paid_at' => $fullyPaid ? now() : $fine->paid_at,
            'received_by' => $receivedBy,
        ]);

        if ($fullyPaid) {
            $fine->borrowing->update([
                'fine_paid' => true,
                'fine_paid_at' => now(),
            ]);
        }

        return $fine->fresh();
    }

    public function waiveFine(Fine $fine): Fine
    {
        $fine->update([
            'status' => 'waived',
            'paid_at' => now(),
        ]);

        $fine->borrowing->update([
            'fine_paid' => true,
            'fine_paid_at' => now(),
        ]);

        return $fine->fresh();
    }
}
