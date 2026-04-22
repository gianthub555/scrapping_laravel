<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\leadCollections;

class empty_profile extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:empty_profile';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $leads = leadCollections::where('state_id', 'ChIJVWqfm3xuk1QRdrgLettlTH0')->get();

        for($i = 0; $i < count($leads); $i++) {

            if (!empty($leads[$i]['external_profiles'])) {
                $decoded = json_decode(html_entity_decode($leads[$i]['external_profiles']), true);
                $leads[$i]['external_profiles'] = $decoded ?: [];
            } else {
                $leads[$i]['external_profiles'] = [];
            }
        }
    }
}
