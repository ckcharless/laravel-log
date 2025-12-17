<?php

namespace App\Jobs;

use App\Models\AppMetric;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SaveMetricJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private array $data)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            AppMetric::create([
                ...$this->data,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            logger()->warning('Metric write failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
