<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $legal = json_decode(file_get_contents(database_path('seeders/data/source/legal.json')), true);

        $pages = [
            'home' => ['title' => 'Home', 'content' => null, 'data' => [],
                'seo_title' => 'Go Aussie Tours | Self Drive, Chauffeur and Coach Tours of Australia',
                'meta_description' => 'Craft your perfect Australian adventure: self drive, private chauffeur or guided coach tours, tailored to you. Request a free quote.'],
            'about' => ['title' => 'About Us', 'content' => null, 'data' => [],
                'seo_title' => 'About Us | Go Aussie Tours', 'meta_description' => 'We\'re here to make your Australian journey smooth, inspiring, and truly unforgettable.'],
            'team' => ['title' => 'Meet Our Team', 'content' => '<p>Meet the passionate travel experts who bring your Australia adventure to life.</p>', 'data' => [],
                'seo_title' => 'Meet Our Team | Go Aussie Tours', 'meta_description' => 'Meet the passionate travel experts who bring your Australia adventure to life.'],
            'contact' => ['title' => 'Contact Us', 'content' => '<p>Have questions or need help planning your trip? Our team is here to assist you every step of the way.</p>',
                'seo_title' => 'Contact Us | Go Aussie Tours', 'meta_description' => 'Have questions or need help planning your trip? Our team is here to assist you every step of the way.'],
            'terms' => ['title' => 'Terms and Conditions', 'content' => $legal['terms'],
                'seo_title' => 'Terms and Conditions | Go Aussie Tours', 'meta_description' => 'Terms and Conditions for using the Go Aussie Tours website and booking tours.'],
            'privacy' => ['title' => 'Privacy Policy', 'content' => $legal['privacy'],
                'seo_title' => 'Privacy Policy | Go Aussie Tours', 'meta_description' => 'How Go Aussie Tours collects, uses and protects your personal information.'],
            'thank-you' => ['title' => 'Thank you', 'content' => null, 'data' => [], 'seo_title' => 'Thank you for your enquiry', 'meta_description' => 'Congratulations on taking your first step to your dream vacation to Australia.', 'noindex' => true],
        ];

        foreach ($pages as $key => $p) {
            Page::updateOrCreate(['key' => $key], $p);
        }
    }
}
