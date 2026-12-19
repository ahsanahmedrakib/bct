<?php

namespace Database\Seeders;

use App\Models\FtpServer;
use Illuminate\Database\Seeder;

class FtpServerSeeder extends Seeder
{
    public function run(): void
    {
        $servers = [
            ['name' => 'FTP-1', 'type' => 'ftp', 'url' => 'http://main.circleftp.net/'],
            ['name' => 'FTP-2', 'type' => 'ftp', 'url' => 'http://10.20.30.40/'],
            ['name' => 'FTP-3', 'type' => 'ftp', 'url' => 'http://172.16.50.4/'],
            ['name' => 'FTP-4', 'type' => 'ftp', 'url' => 'http://172.27.27.84/'],
            ['name' => 'FTP-5', 'type' => 'ftp', 'url' => 'http://10.16.100.244/dashboard.php?session=9826'],
            ['name' => 'FTP-6', 'type' => 'ftp', 'url' => 'https://movies.discoveryftp.net/'],
            ['name' => 'FTP-7', 'type' => 'ftp', 'url' => 'http://10.10.10.3/'],
            ['name' => 'FTP-8', 'type' => 'ftp', 'url' => 'http://pollyflix.cineplexbd.net/'],
            ['name' => 'FTP-9', 'type' => 'ftp', 'url' => 'http://172.19.178.179/'],
            ['name' => 'FTP-10', 'type' => 'ftp', 'url' => 'https://ctgmovies.com/'],
            ['name' => 'FTP-11', 'type' => 'ftp', 'url' => 'http://cineplexbd.net/index.php'],
            ['name' => 'FTP-12', 'type' => 'ftp', 'url' => 'http://10.100.100.10/'],
            ['name' => 'TV-1', 'type' => 'tv', 'url' => 'http://172.20.5.1/'],
            ['name' => 'TV-2', 'type' => 'tv', 'url' => 'http://172.19.178.180/'],
            ['name' => 'TV-3', 'type' => 'tv', 'url' => 'http://10.192.0.3/tv/'],
            ['name' => 'TV-4', 'type' => 'tv', 'url' => 'http://172.21.22.3/'],
            ['name' => 'TV-5', 'type' => 'tv', 'url' => 'http://10.252.253.254/'],
            ['name' => 'TV-6', 'type' => 'tv', 'url' => 'http://bdiptv.net/'],
            ['name' => 'TV-7', 'type' => 'tv', 'url' => 'http://172.21.22.2/'],
        ];

        foreach ($servers as $index => $server) {
            FtpServer::firstOrCreate(
                ['name' => $server['name']],
                [
                    'url' => $server['url'],
                    'type' => $server['type'],
                    'seed' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
