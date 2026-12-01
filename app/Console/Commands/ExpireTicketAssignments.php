<?php

namespace App\Console\Commands;

use App\Services\TicketTimeoutService;
use Illuminate\Console\Command;

class ExpireTicketAssignments extends Command
{
    protected $signature = 'tickets:expire-assignments';

    protected $description = 'Mengembalikan tiket yang melewati batas respons teknisi ke admin';

    public function handle(TicketTimeoutService $service): int
    {
        $expired = $service->expireOverdue();

        $this->info($expired.' tiket dikembalikan ke admin karena timeout.');

        return self::SUCCESS;
    }
}
