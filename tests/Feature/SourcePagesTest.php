<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TourType;
use App\Support\Html;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Pages copied from goaussietours.com: landing pages (typed sections), content pages, source URL redirects. */
class SourcePagesTest extends TestCase
{
    use RefreshDatabase;

    private function landing(string $key, ?string $slug, array $sections): Page
    {
        return Page::create(['key' => $key, 'slug' => $slug, 'template' => 'landing', 'title' => 'Test landing', 'seo_title' => 'Test landing', 'meta_description' => 'Test', 'data' => ['sections' => $sections]]);
    }

    public function test_landing_page_renders_its_sections_and_packages_in_order(): void
    {
        $this->seedContent();
        [$a, $b] = Package::published()->take(2)->get()->all();
        $this->landing('landing-honeymoon', 'honeymoon', [
            ['type' => 'hero', 'title' => 'Find the best value', 'accent' => 'Australian Honeymoon Tours.', 'text' => 'Extraordinary experiences.'],
            ['type' => 'block', 'title' => 'Hand-Picked Journeys', 'packages' => [$b->slug, $a->slug, 'no-such-package']],
            ['type' => 'faq', 'items' => [['Can you make our honeymoon extra special?', 'That’s our favorite thing to do.']]],
            ['type' => 'steps', 'title' => 'Three steps', 'items' => [['Share Your Vision', 'x', null], ['Perfect Your Itinerary', 'y', null], ['Arrive & Celebrate', 'z', null]]],
            ['type' => 'no-such-section'],
        ]);

        $this->get('/honeymoon')->assertOk()
            ->assertSee('<h1 id="hero-title"', false)->assertSee('Australian Honeymoon Tours.')->assertSee('What time of year')
            ->assertSeeInOrder(['Hand-Picked Journeys', $b->title, $a->title])
            ->assertSee('Can you make our honeymoon extra special?')->assertSee('"@type":"FAQPage"', false)
            ->assertSee('Step 3')->assertSee('Arrive &amp; Celebrate', false);
    }

    public function test_tour_type_page_uses_its_copied_landing_page(): void
    {
        $this->seedContent();
        $this->get('/self-drive')->assertOk()->assertDontSee('The Open Road,');
        $this->landing('tour-self-drive', null, [['type' => 'hero', 'title' => 'The Open Road,', 'accent' => 'on a Self-Drive Tour.']]);
        $this->get('/self-drive')->assertOk()->assertSee('The Open Road,')->assertSee('on a Self-Drive Tour.');
    }

    public function test_content_page_shows_its_text_headline_and_listed_packages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        Page::create(['key' => 'src-tasmania', 'slug' => 'tasmania', 'template' => 'content', 'title' => 'Tasmania Tours | Packages',
            'content' => '<h2>Self-Drive Tasmania Vacations</h2><p>Discover the timeless beauty of Tasmania.</p>',
            'data' => ['hero' => ['Find the best value vacation', 'Trip To Tasmania'], 'packages' => [$p->slug]]]);

        $this->get('/tasmania')->assertOk()
            ->assertSee('Trip To Tasmania')->assertSee('<h1 class="text-3xl font-extrabold leading-tight text-brand-blue sm:text-4xl">Self-Drive Tasmania Vacations</h1>', false)
            ->assertSee('Discover the timeless beauty of Tasmania.')->assertSee($p->title)->assertSee('Contact Us');
        $this->get('/no-such-page')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/tasmania'));
    }

    public function test_source_urls_redirect_to_the_copied_pages(): void
    {
        $this->seedContent();
        $p = Package::published()->first();
        $slug = 'why-hiring-a-private-driver-is-the-ultimate-way-to-experience-australia-stress-free';

        $this->get('/about-us')->assertRedirect(route('about'))->assertStatus(301);
        $this->get('/contact-us')->assertRedirect(route('contact'));
        $this->get('/frequently-asked-questions')->assertRedirect(route('faqs'));
        $this->get('/team/adam-smith')->assertRedirect(route('team'));
        $this->get('/blog')->assertRedirect(route('blog.index'));
        $this->get('/category/coach-tours')->assertRedirect(route('blog.index'));
        $this->get('/tours/self-drive')->assertRedirect(url('/self-drive'));
        $this->get('/coach-tours')->assertOk();
        $this->get('/package/'.$p->slug)->assertRedirect(route('packages.show', $p->slug));
        $this->get('/'.$slug)->assertStatus(301)->assertRedirect(route('blog.show', $slug));
        $this->get(route('blog.show', $slug))->assertOk();
        $this->get('/admin')->assertRedirect(); // the /{slug} page route never shadows the admin
    }

    public function test_package_renders_without_a_destination(): void
    {
        $this->seedContent();
        $pkg = Package::create(['tour_type_id' => TourType::first()->id, 'destination_id' => null, 'title' => 'Icons of Tasmania (6 Days)',
            'slug' => 'icons-of-england', 'nights' => 5, 'is_published' => true, 'description' => '<p>London and southern Tasmania.</p>',
            'itinerary' => [['title' => 'HISTORIC LONDON', 'body' => 'Tower of London.', 'images' => []]],
            'overnights' => [['place' => 'London', 'nights' => 5]], 'inclusions' => ['Daily Breakfast'], 'highlights' => ['See the Crown Jewels.']]);

        $this->get($pkg->url())->assertOk()->assertSee('Icons of Tasmania (6 Days)')->assertSeeInOrder(['Day 1', 'HISTORIC LONDON'])
            ->assertSee('5 nights in London')->assertSee('Daily Breakfast')->assertSee('See the Crown Jewels.')->assertSee('Enquire Now');
        $this->get('/packages')->assertOk()->assertSee('Icons of Tasmania');
    }

    public function test_sanitiser_keeps_site_hosted_images_only(): void
    {
        $html = Html::clean('<figure><img src="/storage/media/x-1280.webp" alt="A loch" width="1280" height="720" onerror="alert(1)"></figure><img src="https://evil.example/x.png">');
        $this->assertStringContainsString('<img src="/storage/media/x-1280.webp" alt="A loch" width="1280" height="720">', $html);
        $this->assertStringNotContainsString('evil.example', $html);
        $this->assertStringNotContainsString('onerror', $html);
    }
}
