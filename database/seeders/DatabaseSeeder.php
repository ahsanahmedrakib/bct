<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Admin::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@bct.com',
            'password' => 'admin123',
            'role' => 'superadmin',
        ]);

        $this->call(CategorySeeder::class);
        $this->call(PortfolioSeeder::class);
        $this->call(ProjectCategorySeeder::class);
        $this->call(ProjectSeeder::class);
        $this->call(ServiceSeeder::class);
        $this->call(CaseStudySeeder::class);
        $this->call(TeamMemberSeeder::class);
        $this->call(HeroSlideSeeder::class);
        $this->call(MarqueeItemSeeder::class);
        $this->call(GalleryImageSeeder::class);
        $this->call(BlogPostSeeder::class);
        $this->call(PricingPlanSeeder::class);
        $this->call(InternetHeroSlideSeeder::class);
        $this->call(CoverageAreaSeeder::class);
        $this->call(FtpServerSeeder::class);
        $this->call(DomainHostingPlanSeeder::class);
        $this->call(LocationSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(FooterSeeder::class);
    }
}
