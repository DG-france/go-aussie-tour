<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * The FAQs, reviews and blog posts copied from goaussietours.com (database/seeders/data/source). Reviews are added
 * switched OFF: they stay hidden until the owner confirms they are real and current. Safe to run again.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $load = fn (string $name) => json_decode(File::get(database_path("seeders/data/source/{$name}.json")), true);

        if (! Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id')->exists()) {
            foreach ($load('faqs') as $i => $f) {
                Faq::create(['question' => $f['question'], 'answer' => $f['answer'], 'sort' => $i + 1]);
            }
        }

        if (! Testimonial::exists()) {
            foreach ($load('testimonials') as $i => $t) {
                Testimonial::create(['name' => $t['name'], 'quote' => $t['quote'], 'source' => 'goaussietours.com', 'is_placeholder' => false, 'is_active' => false, 'sort' => $i + 1]);
            }
        }

        foreach ($load('posts') as $p) {
            Post::firstOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'], 'excerpt' => $p['excerpt'], 'body' => \App\Support\Html::clean($p['body']), 'category' => str_replace('-', ' ', $p['category']),
                'is_published' => true, 'published_at' => $p['date'], 'seo_title' => $p['title'],
                'meta_description' => \Illuminate\Support\Str::limit($p['excerpt'], 152),
            ]);
        }
    }
}
