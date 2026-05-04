<?php

namespace App\Jobs;

use App\Models\UserEvent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class StoreUserEventJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;                  // retry 3 times on failure
    public int $backoff = 5;                // wait 5 seconds between retries

    public function __construct(
        private readonly array $payload
    ) {}

    public function handle(): void
    {
        UserEvent::create($this->payload);
    }

    public function failed(\Throwable $e): void
    {
        // log if all retries exhausted
        Log::error('StoreUserEventJob failed', [
            'payload' => $this->payload,
            'error'   => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ]);
    }
}