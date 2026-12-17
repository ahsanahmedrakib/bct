<?php

namespace Database\Seeders;

use App\Models\InternetHeroSlide;
use Illuminate\Database\Seeder;

class InternetHeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'image' => '/images/internet/bct/section.jpg',
                'alt' => 'BCT broadband internet connection',
                'subtitle' => 'Made for Entertainment',
                'title' => 'Great Broadband with Great Price',
                'description' => 'A fully dedicated, super-fast, cost-effective and secured internet connection from a BTRC licensed ISP.',
                'link' => '#pricing',
                'button' => 'View Pricing',
            ],
            [
                'image' => '/images/internet/connected.png',
                'alt' => 'Businesses and homes staying connected with BCT internet',
                'subtitle' => 'Licensed ISP - Uttara, Dhaka',
                'title' => 'Dedicated, Secure & Super-Fast',
                'description' => 'Symmetric fibre throughput with real IP, delivered right to your doorstep - no buffering, day or night.',
                'link' => '/contact',
                'button' => 'Contact Us',
            ],
            [
                'image' => '/images/internet/backup.png',
                'alt' => 'Reliable BCT internet with backup connectivity',
                'subtitle' => '24/7 Local Support',
                'title' => 'Reliable Internet, Around the Clock',
                'description' => 'Industry-leading customer service and 24/7 phone and online support from a local team that knows you.',
                'link' => '/contact',
                'button' => 'Get Connected',
            ],
        ];

        foreach ($slides as $index => $slide) {
            InternetHeroSlide::firstOrCreate(
                ['image' => $slide['image']],
                $slide + [
                    'seed' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
