<?php

namespace App\Services;

use App\Jobs\StoreUserEventJob;

class UserEventService
{
    public function queue(array $data): void
    {
        StoreUserEventJob::dispatch($data)
            ->onQueue('user-events');
    }
}