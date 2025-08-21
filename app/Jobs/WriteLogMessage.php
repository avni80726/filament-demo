<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class WriteLogMessage implements ShouldQueue
{
    use Queueable;

    protected string $message;

    /**
     * Create a new job instance.
     */
    public function __construct(string $message)
    {
        $this->message = $message;
    }
    

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Filament Job executed: ' . $this->message);
    }
}
