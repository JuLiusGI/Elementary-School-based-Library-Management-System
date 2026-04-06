<?php

namespace App\Console\Commands;

use App\Services\ReservationService;
use Illuminate\Console\Command;

class ExpireReservations extends Command
{
    protected $signature = 'library:expire-reservations';

    protected $description = 'Expire ready reservations that have passed their hold period';

    public function handle(ReservationService $reservationService): int
    {
        $count = $reservationService->expireReadyReservations();

        $this->info("Expired {$count} reservation(s).");

        return self::SUCCESS;
    }
}
