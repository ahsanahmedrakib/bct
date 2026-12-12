<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CaseStudySeeder extends Seeder
{
    public function run(): void
    {
        $caseStudies = [
            [
                'title' => 'Custom Web Platform',
                'category' => 'Development',
                'image' => '/images/pages/case-study/case_4_1.jpg',
                'description' => '<p>We designed and built a custom web platform for a growing business that had outgrown its off-the-shelf tools. The new platform centralises operations, automates repetitive workflows and gives the team a single source of truth.</p><p>Built with a modern, scalable stack, the platform is fast, secure and ready to grow with the company.</p>',
            ],
            [
                'title' => 'E-Commerce Store Build',
                'category' => 'Woo Commerce',
                'image' => '/images/pages/case-study/case_4_2.jpg',
                'description' => '<p>A complete WooCommerce store build for a retail brand, covering product catalogue setup, secure checkout, payment gateways and shipping integration.</p><p>The result is a conversion-focused storefront that is easy for the client to manage and simple for customers to shop on any device.</p>',
            ],
            [
                'title' => 'Sales CRM Integration',
                'category' => 'CRM Solutions',
                'image' => '/images/pages/case-study/case_4_3.jpg',
                'description' => '<p>We integrated a sales CRM with the client\'s existing website and communication tools, giving the sales team a clear view of every lead and customer interaction.</p><p>Automated follow-ups and centralised data helped reduce manual work and improved the speed of the sales pipeline.</p>',
            ],
            [
                'title' => 'Corporate Website Redesign',
                'category' => 'Web Design',
                'image' => '/images/pages/case-study/case_4_4.jpg',
                'description' => '<p>A full redesign of a corporate website with a focus on clarity, performance and a modern brand presence. The new design makes key information easier to find for visitors and prospects.</p><p>Responsive layouts and a cleaner content structure deliver a consistent experience across desktop and mobile.</p>',
            ],
            [
                'title' => 'Managed IT Support',
                'category' => 'IT Support',
                'image' => '/images/pages/case-study/case_4_5.jpg',
                'description' => '<p>An ongoing managed IT support engagement covering monitoring, maintenance and helpdesk assistance for a growing team.</p><p>Proactive maintenance and quick response times keep the client\'s systems reliable and their people productive.</p>',
            ],
            [
                'title' => 'Mobile App Development',
                'category' => 'Development',
                'image' => '/images/pages/case-study/case_4_6.jpg',
                'description' => '<p>We developed a mobile application that puts the client\'s services directly in their customers\' hands, with a smooth, intuitive experience on both iOS and Android.</p><p>The app includes secure accounts, push notifications and a clean interface designed for everyday use.</p>',
            ],
            [
                'title' => 'Brand Landing Page',
                'category' => 'Web Design',
                'image' => '/images/pages/case-study/case_4_7.jpg',
                'description' => '<p>A high-impact landing page built to launch a new brand campaign. Clear messaging, strong visuals and focused calls to action guide visitors toward conversion.</p><p>The page is lightweight, fast to load and optimised for both desktop and mobile visitors.</p>',
            ],
        ];

        foreach ($caseStudies as $index => $caseStudy) {
            $category = Category::firstOrCreate(
                ['name' => $caseStudy['category'], 'type' => 'case-study'],
                ['seed' => true, 'sort_order' => $index + 1]
            );

            CaseStudy::updateOrCreate(
                ['title' => $caseStudy['title']],
                [
                    'category_id' => $category->id,
                    'image' => $caseStudy['image'],
                    'description' => $caseStudy['description'],
                    'seed' => true,
                    'sort_order' => $index + 1,
                ]
            );
        }
    }
}
