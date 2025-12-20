<?php

namespace App\Console\Commands;

use App\Models\CheckIn;
use Illuminate\Console\Command;

class DeleteOldCheckIns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'checkins:delete-old';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete check-ins older than 24 hours';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deleted = CheckIn::where('check_in_time', '<', now()->subDay())->delete();
        
        $this->info("Deleted {$deleted} old check-ins.");
        
        return Command::SUCCESS;
    }
}
