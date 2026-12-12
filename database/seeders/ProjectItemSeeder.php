<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use App\Models\ProjectItem;
use Illuminate\Database\Seeder;

class ProjectItemSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'category' => 'Business Websites',
                'title' => 'Corporate Presence Platform',
                'description' => 'A fast, responsive corporate website built to showcase services, build trust and generate qualified leads.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner1.jpg',
            ],
            [
                'category' => 'Business Websites',
                'title' => 'Company Profile Redesign',
                'description' => 'A complete redesign focused on clarity, modern visuals and a smooth browsing experience across devices.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner2.jpg',
            ],
            [
                'category' => 'E-Commerce',
                'title' => 'Online Store Launch',
                'description' => 'A conversion-focused storefront with secure checkout, product management and order tracking.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner3.jpg',
            ],
            [
                'category' => 'E-Commerce',
                'title' => 'Multi-Vendor Marketplace',
                'description' => 'A scalable marketplace connecting vendors and buyers with dashboards, payments and reporting.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner4.jpg',
            ],
            [
                'category' => 'Corporate Branding',
                'title' => 'Brand Identity System',
                'description' => 'Logo, colour palette, typography and guidelines crafted to give the brand a consistent, professional look.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner5.jpg',
            ],
            [
                'category' => 'Corporate Branding',
                'title' => 'Marketing Collateral Suite',
                'description' => 'Business cards, brochures and social templates designed to extend the brand across every touchpoint.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner6.jpg',
            ],
            [
                'category' => 'Web Applications',
                'title' => 'Custom Admin Dashboard',
                'description' => 'An internal dashboard that streamlines operations with real-time data, roles and reporting tools.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner7.jpg',
            ],
            [
                'category' => 'Web Applications',
                'title' => 'Service Booking Portal',
                'description' => 'A booking portal with scheduling, notifications and a clean client-facing experience.',
                'url' => null,
                'image' => '/images/pages/projects/project-inner8.jpg',
            ],
        ];

        foreach ($projects as $index => $project) {
            $category = ProjectCategory::where('title', $project['category'])->first();
            if (! $category) {
                continue;
            }

            ProjectItem::firstOrCreate(
                ['title' => $project['title']],
                [
                    'project_category_id' => $category->id,
                    'description' => $project['description'],
                    'url' => $project['url'],
                    'image' => $project['image'],
                    'seed' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
