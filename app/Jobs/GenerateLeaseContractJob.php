<?php

namespace App\Jobs;

use App\Actions\Lease\GenerateLeaseContractAction;
use App\Models\Lease;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class GenerateLeaseContractJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [10, 30, 60];

    public int $timeout = 120;

    public int $uniqueFor = 3600;

    public function __construct(public Lease $lease) {}

    public function uniqueId(): string
    {
        return (string) $this->lease->id;
    }

    public function handle(GenerateLeaseContractAction $action): void
    {
        $action->handle($this->lease);
    }
}
