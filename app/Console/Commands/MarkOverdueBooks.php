<?php

namespace App\Console\Commands;

use App\Models\Borrowing;
use Illuminate\Console\Command;

class MarkOverdueBooks extends Command
{
    protected $signature = 'library:mark-overdue';

    protected $description = 'Mark active borrowings past their due date as overdue and update overdue days';

    public function handle(): int
    {
        $overdueBorrowings = Borrowing::active()
            ->where('due_date', '<', now()->toDateString())
            ->get();

        $count = 0;

        foreach ($overdueBorrowings as $borrowing) {
            $overdueDays = (int) $borrowing->due_date->diffInDays(now()->startOfDay());

            $borrowing->update([
                'is_overdue' => true,
                'overdue_days' => $overdueDays,
            ]);

            $count++;
        }

        $this->info("Marked {$count} borrowing(s) as overdue.");

        return self::SUCCESS;
    }
}
