<?php

namespace Database\Seeders;

use App\Models\DomainHostingPlan;
use Illuminate\Database\Seeder;

class DomainHostingPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'VPS Hosting',
                'tagline' => 'Outgrown shared hosting? Try a VPS.',
                'price' => '1500',
                'price_prefix' => 'From',
                'period' => 'BDT',
                'features' => [
                    'Upto 16GB Memory',
                    'Upto 8 CPU Cores',
                    'Upto 1TB SSD Disk',
                    '10 TB Bandwidth',
                    '1Gbps Uplink Port',
                ],
                'link' => '/contact',
                'featured' => false,
            ],
            [
                'name' => 'Reseller Hosting',
                'tagline' => 'Resell web hosting and make money!',
                'price' => '3000',
                'price_prefix' => 'From',
                'period' => 'BDT',
                'features' => [
                    'Host Multiple cPanel Accounts',
                    'WHM Reseller Management Panel',
                    'Hosting Automation Software',
                    'Legal Documents & Tutorials',
                    'Free Assistance to Get Started',
                ],
                'link' => '/contact',
                'featured' => true,
            ],
            [
                'name' => 'Dedicated Servers',
                'tagline' => 'For ultimate performance and control.',
                'price' => '6000',
                'price_prefix' => 'From',
                'period' => 'BDT',
                'features' => [
                    'Upto 128GB DDR3 Memory',
                    'Upto 32 CPU Cores',
                    'SSD or SATA Hard Disks',
                    '25TB Bandwidth',
                    '1Gbps Uplink Port',
                ],
                'link' => '/contact',
                'featured' => false,
            ],
        ];

        foreach ($plans as $index => $plan) {
            DomainHostingPlan::firstOrCreate(
                ['name' => $plan['name']],
                [
                    'tagline' => $plan['tagline'],
                    'price' => $plan['price'],
                    'price_prefix' => $plan['price_prefix'],
                    'period' => $plan['period'],
                    'features' => $plan['features'],
                    'link' => $plan['link'],
                    'button_text' => 'Get Started',
                    'featured' => $plan['featured'],
                    'seed' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
