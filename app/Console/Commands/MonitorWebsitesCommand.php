<?php

namespace App\Console\Commands;

use App\Jobs\CheckWebsiteJob;
use App\Models\Website;
use Illuminate\Console\Command;

class MonitorWebsitesCommand extends Command
{
    protected $signature =
    'websites:monitor';

    protected $description =
    'Monitor websites';

    public function handle(): void
    {
        Website::chunk(100, function ($websites) {

            foreach ($websites as $website) {

                CheckWebsiteJob::dispatch(
                    $website
                );
            }
        });
    }
}
