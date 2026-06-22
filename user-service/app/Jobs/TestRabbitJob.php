<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class TestRabbitJob implements ShouldQueue
{
    use Queueable;

    public $userData;

    /**
     * Create a new job instance.
     */
    public function __construct($userData = null)
    {
        $this->userData = $userData;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         logger('RabbitMQ berhasil! User data: ' . json_encode($this->userData));
    }
}
