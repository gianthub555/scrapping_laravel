<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\leadCollections;
use App\Models\states;

class temp_add extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:temp_add';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function parseStateStr($state_str) {
        [$state_name, $state_id] = explode(':', $state_str);
        
        return [
            'state_name' => $state_name,
            'state_id' => $state_id
        ];
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $path = Storage::path("states.txt");

        // if (!file_exists($path)) {
        //     $this->error("File not found: {$path}");
        // }
        
        // $file = fopen($path, 'r');

        // if(!$file) {
        //     $this->error("Error opening file: {$path}");
        // }

        // $line_count = 0;
        
        // while (($line = fgets($file))!== false) {
        //     $line_count ++;
        //     $res = $this->parseStateStr($line);
            
        //     $country = 'United States';
        //     $state_id = trim(rawurldecode($res['state_id']));
        //     $state_name = trim(rawurldecode($res['state_name']));
            
        //     $response = states::create([
        //         'country'=> $country,
        //         'state_id'=> $state_id,
        //         'state_name'=> $state_name
        //     ]);
        // }

        // $this->info("States parsing");

        $leads = leadCollections::get();

        for($i = 0; $i < count($leads); $i ++) {
            $joined_date = date('Y-m-d H:i:s', strtotime($leads[$i]['joined_date']));

            leadCollections::where('id', $leads[$i]['id'])->update(['joined_date' => $joined_date]);
        }

        // STR_TO_DATE(REPLACE(SUBSTRING('2024-08-07T19:02:22.558060Z', 1, 19), 'T', ' '), '%Y-%m-%d %H:%i:%s')
    }
}
