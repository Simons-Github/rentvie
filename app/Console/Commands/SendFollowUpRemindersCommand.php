<?php

namespace App\Console\Commands;

use App\Actions\FollowUp\SendFollowUpRemindersAction;
use Illuminate\Console\Command;

class SendFollowUpRemindersCommand extends Command
{
    protected $signature = 'follow-ups:send';

    protected $description = 'Send reminder emails for stale open applications and unsigned leases';

    public function handle(SendFollowUpRemindersAction $action): int
    {
        $counts = $action->handle();

        $this->info("Sent {$counts['applications']} application reminder(s) and {$counts['leases']} signature reminder(s).");

        return self::SUCCESS;
    }
}
