<?php

namespace OpenSentinel\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PruneIssues extends Command
{
    protected $signature = 'open-sentinel:prune:issues {--days=30 : Delete entries older than this many days}';

    protected $description = 'Delete old events and issues without remaining events';

    public function handle(): int
    {
        $days = max(0, (int) $this->option('days'));
        $cutoff = Carbon::now()->subDays($days);

        $this->info("Deleting events older than {$cutoff}...");

        $deletedEvents = 0;

        DB::table('events')
            ->where('occurred_at', '<', $cutoff)
            ->chunkById(1000, function ($events) use (&$deletedEvents) {
                $ids = $events->pluck('id');

                $deletedEvents += DB::table('events')
                    ->whereIn('id', $ids)
                    ->delete();
            });

        $this->info("Deleted {$deletedEvents} events.");

        $this->info('Deleting issues without remaining events...');

        $deletedIssues = 0;

        DB::table('issues')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('events')
                    ->whereColumn('events.issue_id', 'issues.id');
            })
            ->chunkById(1000, function ($issues) use (&$deletedIssues) {
                $ids = $issues->pluck('id');

                $deletedIssues += DB::table('issues')
                    ->whereIn('id', $ids)
                    ->delete();
            });

        $this->info("Deleted {$deletedIssues} issues.");

        $this->info('Issue pruning completed successfully.');

        return self::SUCCESS;
    }
}
