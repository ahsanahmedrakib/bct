<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['title' => 'Business Websites'],
            ['title' => 'E-Commerce'],
            ['title' => 'Corporate Branding'],
            ['title' => 'Web Applications'],
        ];

        foreach ($categories as $index => $category) {
            ProjectCategory::firstOrCreate(
                ['name' => $category['title']],
                $category + ['seed' => true, 'sort_order' => $index + 1]
            );
        }
    }
}
