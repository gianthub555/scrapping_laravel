<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use App\Models\proxyIps;

class parse_proxy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:parse_proxy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function parseProxy($proxyString)
    {
        [$ip, $port, $username, $password] = explode(':', $proxyString);
        return [
            'url' => "http://{$username}:{$password}@{$ip}:{$port}",
            'ip' => $ip,
            'port' => $port,
            'username' => $username,
            'password' => $password,
        ];
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = Storage::path("proxies.txt");
        
        if (!file_exists($path)) {
            $this->error("File not found: {$path}");
        }
        
        $file = fopen($path, 'r');

        if(!$file) {
            $this->error("Error opening file: {$path}");
        }

        $line_count = 0;
        
        while (($line = fgets($file))!== false) {
            $line_count ++;
            $res = $this->parseProxy($line);

            $url = preg_replace('/\s+/', '', $res['url']);

            $response = proxyIps::create([
                'url'=> $url,
                'ip'=> $res['ip'],
                'port'=> $res['port'],
                'username'=> $res['username'],
                'password'=> $res['password']
            ]);
        }

        $this->info("Proxy parsing");
    }
}
