<?php

namespace App\Console\Commands;

use App\Models\Property;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ExpireOldListings extends Command
{
    protected $signature = 'properties:expire {--days=90 : Days after which approved listings expire}';
    protected $description = 'Mark old approved listings as expired/pending review';

    public function handle()
    {
        $days = (int) $this->option('days');

        $count = Property::where('status', 'approved')
            ->where('approved_at', '<', now()->subDays($days))
            ->update(['status' => 'pending']);

        $this->info("Marked {$count} properties as pending (older than {$days} days).");
        Log::info("ExpireOldListings: {$count} properties marked pending.");
    }
}
