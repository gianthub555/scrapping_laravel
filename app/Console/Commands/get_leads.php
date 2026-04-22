<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use App\Models\states;
use App\Models\proxyIps;
use App\Models\leadCollections;
use App\Models\deduplicationIds;

class get_leads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:get_leads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    protected function getRandProxy() {
        return proxyIps::all()->random();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $states = states::get();
        // for($i = 18; $i < count($states); $i ++) {
        //     $state = $states[$i];
        //     // $api = "https://app.usebraintrust.com/api/talent/?ordering=newest&page=1&place_id=".$states[$i]['state_id'];
        //     // $this->getApiData($api, $states[$i]['state_id']);
            // $state_id = $state['state_id'];
            $state_id = "ChIJVTPokywQkFQRmtVEaUZlJRA";
    
            $api = "https://app.usebraintrust.com/api/talent/?ordering=newest&page=1&place_id={$state_id}";
            $res = $this->getApiData($api, $state_id);
        // }

    }
    
    private function getApiData($api, $state_id) {
        $proxy = $this->getRandProxy();

        $client = new Client([
            'proxy' => $proxy['url'],
            'timeout' => 60,
            'headers' => [
                'User-Agent' => 'prism_799308671=af991bfd-e6e7-4b8b-b2f8-bbbb6efdf396; _ga=GA1.2.354616165.1761672769; _gcl_au=1.1.641255572.1761672771; _ga=GA1.3.354616165.1761672769; __stripe_mid=add4cf30-75fa-4882-bfba-0b02f37c04cb9e585a; _gid=GA1.2.1150336966.1763114315; sessionid=0at6rk2jg3t47r096b2lvsg0g5pr3wx6; csrftoken=XeBxzdQWAM7j1IZqYqqteTfMNMVjdMIO; __stripe_sid=af688477-081b-4157-b632-295004342bbb34a475; amp_amplit_usebraintrust.com=mony40d7VIHdG4HivkRU76.MTkzMDQ1OA==..1ja1r29ks.1ja1rmlss.1l.0.1l; _ga_9JRKRMJE41=GS2.2.s1763146016$o4$g1$t1763148447$j60$l0$h0; _gat_UA-141203709-1=1; amp_amplit=mony40d7VIHdG4HivkRU76.MTkzMDQ1OA==..1ja1r3iet.1ja1tebg6.46.1.47; _gat=1',
                'Accept' => 'application/json, text/plain, */*',
                'Referer' => 'https://app.usebraintrust.com/',
                'Cookie' => 'prism_799308671=af991bfd-e6e7-4b8b-b2f8-bbbb6efdf396; _ga=GA1.2.354616165.1761672769; _gcl_au=1.1.641255572.1761672771; _ga=GA1.3.354616165.1761672769; __stripe_mid=add4cf30-75fa-4882-bfba-0b02f37c04cb9e585a; _gid=GA1.2.1150336966.1763114315; sessionid=0at6rk2jg3t47r096b2lvsg0g5pr3wx6; csrftoken=XeBxzdQWAM7j1IZqYqqteTfMNMVjdMIO; __stripe_sid=af688477-081b-4157-b632-295004342bbb34a475; amp_amplit_usebraintrust.com=mony40d7VIHdG4HivkRU76.MTkzMDQ1OA==..1ja1r29ks.1ja1rmlss.1l.0.1l; _ga_9JRKRMJE41=GS2.2.s1763146016$o4$g1$t1763148447$j60$l0$h0; _gat_UA-141203709-1=1; amp_amplit=mony40d7VIHdG4HivkRU76.MTkzMDQ1OA==..1ja1r3iet.1ja1tebg6.46.1.47; _gat=1',
                'Accept-Language' => 'en-US,en;q=0.9',
                'Connection' => 'keep-alive',
            ],
        ]);

        $response = $client->get($api);
        $data = json_decode($response->getBody(), true);
        
        $results = $data['results'];
        for($i = 0; $i < count($results); $i ++) {
            $talent_id = $results[$i]['id'];
            
            $exists = deduplicationIds::where('talent_id', $talent_id)->exists();

            if ($exists) {
                $this->info("Already processed, skipping: {$talent_id}");
                leadCollections::where('talent_id', $talent_id)->update(['state_id' => $state_id]);
                continue;
            }

            try {
                $talent_api = "https://app.usebraintrust.com/api/freelancers/{$talent_id}";

                $proxy = $this->getRandProxy();

                $client = new Client([
                    'proxy' => $proxy['url'],
                    'timeout' => 60,
                    'headers' => [
                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36',
                        'Accept' => 'application/json, text/plain, */*',
                        'Referer' => 'https://app.usebraintrust.com/',
                        'Cookie' => 'hubspotutk=b1afdcfaa2d1d5f6bb38724fbf912f97; messagesUtk=3af9087fe5c542789b070ceafaafe749; __stripe_mid=cb2e7208-8bc1-44a4-af4d-1af92a5210fd5af5b5; _ga=GA1.3.1756504087.1748459661; prism_799308671=96ad174b-ffa4-4115-aae6-5e8a80d9e017; sessionid=zcx3fw6vo4yny951vpuq2yr1ztgvwufs; csrftoken=S3ZlIFuqam0BjgKqxjT1jQExL9XmwQ3A; amp_amplit_usebraintrust.com=zYrq_-IyzLZtlTtage329n.ODEwNjU4..1j2fdn37h.1j2fejln7.2q.2.2s; _ga_S6WX68JH9B=deleted; _gcl_au=1.1.2054846435.1756588098; _reb2buid=774276a8-bbd5-48ba-9869-0d34bc1bd91e; _reb2butk=YjFhZmR46DJ4HW4LL61jZmFhMmQxZDVmNmJiMzg3MjRmYmY5MTJmOTc=; _ga_S6WX68JH9B=GS2.1.s1759203069$o105$g1$t1759203076$j53$l0$h0; __hstc=83111753.b1afdcfaa2d1d5f6bb38724fbf912f97.1748459657421.1757902329175.1759647212834.8; _ga_998760L6PC=GS2.1.s1759647210$o8$g1$t1759647228$j42$l0$h0; _ga=GA1.2.1756504087.1748459661; _gid=GA1.2.2067436310.1762044351; _gat_UA-141203709-1=1; _gat=1; _ga_9JRKRMJE41=GS2.2.s1762304544$o149$g1$t1762304545$j59$l0$h0; __stripe_sid=b20c20b4-3f01-4bb4-8b9b-da3ee9eee63c57b8cf; amp_amplit=zYrq_-IyzLZtlTtage329n.ODEwNjU4..1j98oii0p.1j98ojg3k.c3c.15.c4h', // consider moving this out or rotating safely
                        'Accept-Language' => 'en-US,en;q=0.9',
                        'Connection' => 'keep-alive',
                    ],
                ]);

                $response = $client->get($talent_api);
                $res = json_decode($response->getBody(), true);

                $external_links = $res['external_profiles'];
                if (count($external_links) === 0) {
                    $this->info("Not existed any external profiles: {$talent_id}");
                    continue;
                }

                $joined_date = date('Y-m-d H:i:s', strtotime($res['user']['created']));

                // NOTE: $results[$i] is not defined in your snippet. Replace it with your real source.
                $ret = leadCollections::create([
                    'talent_id' => $talent_id,
                    'location' => $res['location'] ?? null,
                    'superpowers' => json_encode($results[$i]['superpowers'] ?? []),
                    'public_name' => $res['user']['public_name'] ?? null,
                    'avatar' => $res['user']['avatar'] ?? ($res['user']['gravatar'] ?? null),
                    'approved' => $res['approved'] ?? null,
                    'availability_for_work' => $res['availability_for_work'] ?? null,
                    'external_profiles' => json_encode($res['external_profiles'] ?? []),
                    'role' => json_encode($res['role'] ?? []),
                    'total_info' => json_encode($results[$i] ?? []),
                    'joined_date' => $joined_date ?? null,
                    'state_id' => $state_id
                ]);

                // mark as processed only after successful create
                deduplicationIds::create([
                    'talent_id' => $talent_id,
                    'joined_at' => $res['user']['created']
                ]);

                $this->info("Created a lead: {$ret['id']} - {$res['user']['created']}");
            } catch (\Throwable $e) {
                $this->info("Error occurred: {$e->getMessage()}");
            }
        }

        if($data['next'] === null || $data['next'] === "") {
            $state = states::where("state_id", $state_id)
                ->update(['total_cnt' => $data['count']]);
            return $data['count'];
        } else {
            $url = str_replace("http://", "https://", $data['next']);
            $this->getApiData($url, $state_id);
        }
    }
}
