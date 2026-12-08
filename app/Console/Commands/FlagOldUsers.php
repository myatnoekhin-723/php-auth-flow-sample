<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// php artisan users:flag-old --minutes=2
// Flags every 'user' (not admins) created more than N minutes ago who isn't flagged yet.
#[Signature('users:flag-old {--minutes=2 : Flag users older than this many minutes}')]
#[Description('Flag regular users created more than N minutes ago')]
class FlagOldUsers extends Command
{
    public function handle()
    {
        $minutes = (int) $this->option('minutes');

        // One UPDATE ... WHERE query; update() returns the number of rows changed.
        $count = User::where('role', 'user')
            ->where('is_flagged', false)
            ->where('created_at', '<', now()->subMinutes($minutes))
            ->update(['is_flagged' => true]);

        $this->info("Flagged {$count} users.");
    }
}
