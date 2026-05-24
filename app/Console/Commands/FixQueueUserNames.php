<?php

namespace App\Console\Commands;

use App\Models\Queue;
use App\Models\User;
use Illuminate\Console\Command;

class FixQueueUserNames extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:fix-user-names';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Fix queue entries to show registered user names instead of "Tamu"';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to fix queue user names...');

        // Find all queues with user_id but guest_name starting with "Tamu"
        $queues = Queue::whereNotNull('user_id')
            ->where(function ($query) {
                $query->where('guest_name', 'like', 'Tamu %')
                    ->orWhereNull('guest_name');
            })
            ->with('user')
            ->get();

        $updated = 0;
        $skipped = 0;

        foreach ($queues as $queue) {
            if ($queue->user) {
                $queue->update(['guest_name' => $queue->user->name]);
                $this->line("✓ Queue #{$queue->queue_number} updated to: {$queue->user->name}");
                $updated++;
            } else {
                $this->warn("✗ Queue #{$queue->queue_number} has user_id but no associated user");
                $skipped++;
            }
        }

        $this->newLine();
        $this->info("Completed! Updated: {$updated}, Skipped: {$skipped}");
    }
}
