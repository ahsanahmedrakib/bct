<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'quote' => 'Their IT solutions greatly improved our workflow and enhanced productivity across teams. Reliable technology services we can always trust. The team delivered innovative strategies.',
                'name' => 'Bisirat Futsum',
                'role' => 'Digital Manager',
                'avatar' => '/images/home/avatar-01.jpg',
            ],
            [
                'quote' => 'Working with this team transformed our digital operations. Their proactive support and seamless implementation exceeded all our initial expectations.',
                'name' => 'Marcus Vance',
                'role' => 'CTO, TechCorp',
                'avatar' => '/images/home/avatar-02.jpg',
            ],
            [
                'quote' => 'Exceptional quality of work and incredible communication. They guided us every step of the way to complete our cloud migration smoothly.',
                'name' => 'Sarah Jenkins',
                'role' => 'Operations Lead',
                'avatar' => '/images/home/avatar-03.jpg',
            ],
        ];

        foreach ($testimonials as $index => $testimonial) {
            Testimonial::firstOrCreate(
                ['name' => $testimonial['name'], 'quote' => $testimonial['quote']],
                $testimonial + ['seed' => true, 'rating' => 5, 'sort_order' => $index + 1]
            );
        }
    }
}
