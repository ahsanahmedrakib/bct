<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['title' => 'Business Websites', 'image' => '/images/pages/projects/project-inner1.jpg'],
            ['title' => 'E-Commerce', 'image' => '/images/pages/projects/project-inner2.jpg'],
            ['title' => 'Corporate Branding', 'image' => '/images/pages/projects/project-inner3.jpg'],
            ['title' => 'Web Applications', 'image' => '/images/pages/projects/project-inner4.jpg'],
        ];

        foreach ($categories as $index => $category) {
            ProjectCategory::firstOrCreate(
                ['title' => $category['title']],
                $category + ['seed' => true, 'sort_order' => $index + 1]
            );
        }
    }
}
