<?php

namespace App\Jobs;

use App\Models\HttpAudit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SaveHttpAuditJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(private array $data) {}

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            HttpAudit::create($this->data);
        } catch (\Throwable $e) {
            logger()->warning('HTTP audit write failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
