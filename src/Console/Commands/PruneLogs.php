<?php

namespace OpenSentinel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PruneLogs extends Command
{
    protected $signature = 'open-sentinel:prune:logs {--days=30 : Delete entries older than this many days}';

    protected $description = 'Delete old log entries';

    public function handle(): int
    {
        $days = max(0, (int) $this->option('days'));
        $cutoff = Carbon::now()->subDays($days);

        $this->info("Deleting log entries older than {$cutoff}...");

        $deleted = 0;

        DB::table('log_entries')
            ->where('occurred_at', '<', $cutoff)
            ->chunkById(1000, function ($entries) use (&$deleted) {
                $ids = $entries->pluck('id');

                $deleted += DB::table('log_entries')
                    ->whereIn('id', $ids)
                    ->delete();
            });

        $this->info("Deleted {$deleted} log entries.");
        $this->info('Log pruning completed successfully.');

        return self::SUCCESS;
    }
}
