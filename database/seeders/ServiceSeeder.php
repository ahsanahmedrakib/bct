<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'IT Strategy & Planning',
                'image' => '/images/pages/services/sv-1.jpg',
                'icon' => 'M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z',
                'description' => 'Assessing current IT infrastructure and aligning it with business goals. Developing a roadmap for technology adoption and growth.',
            ],
            [
                'title' => 'Web Development',
                'image' => '/images/pages/services/sv-2.jpg',
                'icon' => 'M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z',
                'description' => 'Designing and building fast, secure, and scalable websites tailored to your brand and business goals.',
            ],
            [
                'title' => 'Cloud Consulting',
                'image' => '/images/pages/services/sv-3.jpg',
                'icon' => 'M2.25 15a4.5 4.5 0 004.5 4.5H18a3.75 3.75 0 001.332-7.257 3 3 0 00-3.758-3.848 5.25 5.25 0 00-10.233 2.33A4.502 4.502 0 002.25 15z',
                'description' => 'Planning, migrating, and optimising your infrastructure on the cloud for performance and cost efficiency.',
            ],
            [
                'title' => 'Machine Learning',
                'image' => '/images/pages/services/sv-4.jpg',
                'icon' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z',
                'description' => 'Building AI-driven models and intelligent automation to extract insights and drive smarter decisions.',
            ],
            [
                'title' => 'House Renovation',
                'image' => '/images/pages/services/sv-5.jpg',
                'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25',
                'description' => 'Complete planning and execution of renovation projects with expert management and quality delivery.',
            ],
            [
                'title' => 'Material Supply',
                'image' => '/images/pages/services/sv-6.jpg',
                'icon' => 'M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z',
                'description' => 'Reliable supply of high-quality materials to keep your projects on schedule and within budget.',
            ],
            [
                'title' => 'General Contracting',
                'image' => '/images/pages/services/sv-7.jpg',
                'icon' => 'M11.42 15.17l-5.1-5.1m0 0L11.42 4.97m-5.1 5.1H21M3 3h.01M3 21h.01',
                'description' => 'End-to-end management of construction and delivery projects from concept to completion.',
            ],
            [
                'title' => 'Architecture Design',
                'image' => '/images/pages/services/sv-8.jpg',
                'icon' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21',
                'description' => 'Creative, functional architectural designs that bring your vision to life with precision and style.',
            ],
        ];

        foreach ($services as $index => $service) {
            Service::firstOrCreate(
                ['title' => $service['title']],
                $service + ['seed' => true, 'sort_order' => $index + 1]
            );
        }
    }
}
