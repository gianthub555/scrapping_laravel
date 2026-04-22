<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Models\IpResource;
use App\Models\AsnResource;
use App\Models\Contact;
use App\Models\EmailTicket;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Symfony\Component\DomCrawler\Crawler;
use App\Mail\ResourceContactMail;

class DownloadLacnicData extends Command
{
    protected $signature = 'app:crawler';

    protected $talent_url = 'https://app.usebraintrust.com/api/talent/?ordering=newest&place_id=ChIJVWqfm3xuk1QRdrgLettlTH0';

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

    protected function getRandomProxy()
    {
        return $this->parseProxy('161.35.120.71:10000:vaha6oju:gocoyoha');
    }

    protected function parseRdapContacts(string $rdapData)
    {
        $contacts = [];
        try {
            $data = json_decode($rdapData, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception('Invalid JSON response');
            }
            if (isset($data['entities']) && is_array($data['entities'])) {
                foreach ($data['entities'] as $entity) {
                    $contact = [
                        'handle' => $entity['handle'] ?? 'N/A',
                        'name' => 'N/A',
                        'email' => 'N/A',
                        'country' => 'N/A',
                    ];
                    if (isset($entity['vcardArray'][1])) {
                        foreach ($entity['vcardArray'][1] as $vcard) {
                            if ($vcard[0] === 'fn') {
                                $contact['name'] = $vcard[3] ?? 'N/A';
                            } elseif ($vcard[0] === 'email') {
                                $contact['email'] = $vcard[3] ?? 'N/A';
                            }
                        }
                    }
                    $contacts[] = $contact;
                }
            }
        } catch (\Exception $e) {
            $this->error('Failed to parse RDAP data: ' . $e->getMessage());
        }
        return $contacts;
    }

    protected function parseNicBrWhois(string $whoisData)
    {
        $data = preg_split('/\s+/', trim($whoisData));
        $emails = array_filter($data, function ($item) {
            return filter_var($item, FILTER_VALIDATE_EMAIL);
        });
        $filtered = array_filter($emails, function($emails) {
            return !in_array($emails, ['cert@cert.br', 'mail-abuse@cert.br']);
        });
        return $filtered;
    }

    protected function checkBgpStatus(string $prefix)
    {
        $maxRetries = 3;
        $retryCount = 0;

        // while ($retryCount < $maxRetries) {
        $proxy = $this->getRandomProxy();
        $client = new Client([
            'proxy' => $proxy['url'],
            'timeout' => 10,
        ]);

        $url = "https://irrexplorer.nlnog.net/api/prefixes/prefix/{$prefix}";


        try {
            $response = $client->get($url);

            $data = json_decode($response->getBody(), true);
            $targetPrefix = $prefix;

            // Find item with matching prefix
            $result = null;
            foreach ($data as $item) {
                if ($item['prefix'] === $targetPrefix) {
                    $result = $item;
                    break;
                }
            }
            $advertised = empty($result['bgpOrigins']) ? 0 : 1;
            return $advertised;
        } catch (RequestException $e) {
            $retryCount++;
            if ($retryCount >= $maxRetries) {
                return ['advertised' => false, 'child_prefixes' => []];
            }
            sleep(1); // Delay before retrying
        }
        // }
        return false;
    }
    protected function checkAsnStatus(string $prefix): array
    {
        $maxRetries = 3;
        $retryCount = 0;
        $ip_list = [];

        while ($retryCount < $maxRetries) {
            $proxy = $this->getRandomProxy();
            $client = new Client([
                'proxy' => $proxy['url'],
                'timeout' => 10,
            ]);

            $url = "https://irrexplorer.nlnog.net/api/prefixes/asn/{$prefix}";

            try {
                $response = $client->get($url);
                $data = json_decode($response->getBody(), true);

                // Find items with matching prefix
                foreach ($data['directOrigin'] as $item) {
                    if (count($item['bgpOrigins']) === 0) {
                        $ip_list[] = $item['prefix'];
                    }
                }

                return $ip_list;
            } catch (RequestException $e) {
                $retryCount++;
                if ($retryCount === $maxRetries) {
                    return []; // Return empty array after all retries failed
                }
                sleep(1); // Delay before retrying
            }
        }

        return $ip_list;
    }
    public function handle()
    {

        foreach ($this->rirUrls as $rir => $url) {
            $this->info("Downloading {$rir} data from {$url}");
            // $response = Http::timeout(60)->get($url);

            // if ($response->successful()) {
                $filename = now()->format('Y-m-d') . "-{$rir}.txt";
                // Storage::put("downloads/{$rir}/{$filename}", $response->body());
                $this->info("File saved: downloads/{$rir}/{$filename}");
                $path = Storage::path("downloads/{$rir}/{$filename}");

                if (!file_exists($path)) {
                    $this->error("File not found: {$path}");
                    continue;
                }

                $file = fopen($path, 'r');
                if (!$file) {
                    $this->error("Error opening file: {$path}");
                    continue;
                }

                $lineLimit = (int) $this->option('limit');
                $lineCount = 0;

                while (($line = fgets($file)) !== false) {
                    $lineCount++;
                    if ($lineCount > 4) {
                        if (empty(trim($line)) || str_starts_with(trim($line), '#')) {
                            continue;
                        }
                        $data = explode('|', trim($line));
                        if (count($data) < 7) {
                            $this->warn("Invalid data format at line {$lineCount}: {$line}");
                        }
                        try {
                            if ($data[2] === 'asn') {
                                $existing = AsnResource::where('info', $line)->first();

                                if (!$existing) {
                                    $asnResource = AsnResource::create([
                                        'rir' => $data[0],
                                        'country_code' => $data[1],
                                        'asn' => $data[3],
                                        'count' => (int) $data[4],
                                        'allocation_date' => \DateTime::createFromFormat('Ymd', $data[5]) ? $data[5] : null,
                                        'status' => $data[6] ? $data[6] : "",
                                        'info' => $line,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                    $prefix = $data[3];
                                    $contact_emails = [];
                                    $proxy = $this->getRandomProxy();
                                    $httpClient = new Client([
                                        'timeout' => 100,
                                    ]);

                                    try {
                                        $whoisUrl = "https://rdap-redirect.lacnic.net/rdap/whois/" . urlencode($prefix);
                                        $whoisResponse =  $httpClient->get($whoisUrl);
                                        if ($whoisResponse->getStatusCode() === 200) {
                                            $crawler = new Crawler($whoisResponse->getBody()->getContents());
                                            $whoisText = $crawler->text();
                                            $contact_emails = $this->parseNicBrWhois($whoisText);
                                        }
                                    } catch (RequestException $e) {
                                        sleep(1); // Delay before retrying
                                    }
                                    $NonAdvertiseIps = $this->checkAsnStatus($prefix);
                                    $asnResource->update([
                                        'contact_emails' => json_encode($contact_emails),
                                        'nonips' => json_encode($NonAdvertiseIps),
                                    ]);

                                    foreach ($contact_emails as $contact) {
                                        $content = [];
                                        $content['typs'] = "Asn";
                                        $content['asn'] = $prefix;
                                        $content['data'] = json_encode($NonAdvertiseIps);
                                        $ticket = EmailTicket::create([
                                            'resource_id' => $asnResource->id,
                                            'resource_type' => "asn",
                                            'contact_email' => $contact,
                                            'content' => json_encode($content),
                                            'status' => 'sent',
                                            'sent_at' => now(),
                                        ]);
                                        // Mail::to($contact)->queue(new ResourceContactMail($content));
                                    }
                                    $this->info("Processed IP: {$prefix}, Advertised: ");
                                }
                            } else if ($data[2] === 'ipv4') {
                                $existing = IpResource::where('info', $line)->first();
                                if (!$existing) {
                                    $ipCount = (int) $data[4];
                                    $cidrPrefix = 32 - (int) round(log($ipCount, 2));
                                    $prefix = $data[3];

                                    $ipResource = IpResource::create([
                                        'rir' => $data[0],
                                        'country_code' => $data[1],
                                        'type' => $data[2],
                                        'prefix' => $prefix,
                                        'ip_count' => $ipCount,
                                        'cidr_prefix' => $cidrPrefix,
                                        'allocation_date' => \DateTime::createFromFormat('Ymd', $data[5]) ? $data[5] : null,
                                        'status' => $data[6] ? $data[6] : "",
                                        'info' => $line,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);

                                    $maxRetries = 3;
                                    $retryCount = 0;
                                    $contact_emails = [];
                                    $proxy = $this->getRandomProxy();
                                    $httpClient = new Client([
                                        // 'proxy' => $proxy['url'],
                                        'timeout' => 100,
                                    ]);
                                    $this->info("Fetching WHOIS/RDAP for {$prefix}/{$cidrPrefix} using proxy {$proxy['ip']}:{$proxy['port']}");

                                    try {
                                        $whoisUrl = "https://rdap-redirect.lacnic.net/rdap/whois/" . urlencode($prefix) . "/" . $cidrPrefix;
                                        $whoisResponse = $httpClient->get($whoisUrl);
                                         var_dump($whoisResponse);
                                        if ($whoisResponse->getStatusCode() === 200) {
                                            $crawler = new Crawler($whoisResponse->getBody()->getContents());
                                            $whoisText = $crawler->text();
                                            // var_dump($whoisText);
                                            $contact_emails = $this->parseNicBrWhois($whoisText);
                                        }else{
                                            $whoisUrl = "https://tools.labs.lacnic.net/tools/dashboard?id=" . urlencode($prefix) . "/" . $cidrPrefix;
                                            $whoisResponse = $httpClient->get($whoisUrl);
                                            if ($whoisResponse->getStatusCode() === 200) {
                                                $crawler = new Crawler($whoisResponse->getBody()->getContents());
                                                $whoisText = $crawler->text();
                                                // var_dump($whoisText);
                                                $contact_emails = $this->parseNicBrWhois($whoisText);
                                            }
                                        }
                                        var_dump($contact_emails);
                                    } catch (RequestException $e) {
                                        sleep(60000); // Delay before retrying
                                    }

                                    $bgpStatus = $this->checkBgpStatus($prefix . "/" . $cidrPrefix);
                                    $ipResource->update([
                                        'contact_emails' => json_encode($contact_emails),
                                        'bgp_advertised' => $bgpStatus===1?true:false,
                                     
                                    ]);
                                    if ($bgpStatus == 0) {
                                        foreach ($contact_emails as $contact) {
                                            $content = [];      
                                            $content['type'] = "Ipv4";                                   
                                            $content['ipv4'] = $prefix;
                                            // $ticket = EmailTicket::create([
                                            //     'resource_id' => $ipResource->id,
                                            //     'resource_type' => "ipv4",
                                            //     'contact_email' => $contact,
                                            //     'content' => json_encode($content),
                                            //     'status' => 'sent',
                                            //     'sent_at' => now(),
                                            // ]);
                                            // Mail::to($contact)->queue(new ResourceContactMail($content));
                                        }
                                    }

                                    $this->info("Processed IP: {$prefix}, Advertised: ");
                                }
                            } else if ($data[2] === 'ipv6') {
                                $existing = IpResource::where('info', $line)->first();
                                if (count($existing)!==0) {
                                    $ipCount = (int) $data[4];
                                    $cidrPrefix = $data[4];
                                    $prefix = $data[3];

                                    $ipResource = IpResource::create([
                                        'rir' => $data[0],
                                        'country_code' => $data[1],
                                        'type' => $data[2],
                                        'prefix' => $prefix,
                                        'ip_count' => $ipCount,
                                        'cidr_prefix' => $cidrPrefix,
                                        'allocation_date' => \DateTime::createFromFormat('Ymd', $data[5]) ? $data[5] : null,
                                        'status' => $data[6] ? $data[6] : "",
                                        'info' => $line,
                                        'created_at' => now(),
                                        'updated_at' => now(),
                                    ]);
                                    $contact_emails = [];
                                   
                                        $proxy = $this->getRandomProxy();
                                        $httpClient = new Client([
                                            'timeout' => 100,
                                        ]);
                                        $this->info("Fetching WHOIS/RDAP for {$prefix}/{$cidrPrefix} using proxy {$proxy['ip']}:{$proxy['port']}");

                                        try {
                                            $whoisUrl = "https://rdap-redirect.lacnic.net/rdap/whois/" . urlencode($prefix) . "/" . $cidrPrefix;
                                            $whoisResponse = $httpClient->get($whoisUrl);
                                            if ($whoisResponse->getStatusCode() === 200) {
                                                $crawler = new Crawler($whoisResponse->getBody()->getContents());
                                                $whoisText = $crawler->text();
                                                print_r($whoisText);
                                                $contact_emails = $this->parseNicBrWhois($whoisText);
                                            }
                                        } catch (RequestException $e) {
                                            sleep(1); // Delay before retrying
                                        }
                                   

                                    $bgpStatus = $this->checkBgpStatus($prefix . "/" . $cidrPrefix);

                                    $ipResource->update([
                                        'contact_email' => json_encode($contact_emails),
                                        'bgp_advertised' => $bgpStatus===1?true:false,
                                    ]);
                                    if ($bgpStatus == 0) {
                                        foreach ($contact_emails as $contact) {
                                            $content = [];
                                            $content['type'] = "Ipv6";
                                            $content['ipv6'] = $prefix;
                                            $ticket = EmailTicket::create([
                                                'resource_id' => $ipResource->id,
                                                'resource_type' => "ipv6",
                                                'contact_email' => $contact,
                                                'content' => json_encode($content),
                                                'status' => 'sent',
                                                'sent_at' => now(),
                                            ]);
                                            // Mail::to($contact)->queue(new ResourceContactMail($content));
                                        }
                                    }

                                    $this->info("Processed IP: {$prefix}, Advertised: " );
                                }
                            }
                        } catch (\Exception $e) {
                            $this->error("Error processing line {$lineCount}: {$e->getMessage()}");
                        }
                    }
                }

                fclose($file);
                $this->info("Processed {$lineCount} lines for {$rir}.");
            // } else {
            //     $this->error("Failed to download {$rir} file: {$response->status()}");
            // }
        }
    }
}
