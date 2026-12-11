<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\TravelStyle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Destination, travel style and tour type pages show their own FAQs; everything else shows the general (home) ones. */
class PageFaqTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
        $tas = Destination::where('slug', 'tasmania')->firstOrFail();
        Faq::create(['question' => 'How do we get to Tasmania?', 'answer' => 'By air or sea.', 'destination_id' => $tas->id, 'sort' => 1]);
        Faq::create(['question' => 'What makes a luxury trip?', 'answer' => 'The details.', 'travel_style_id' => TravelStyle::where('slug', 'luxury')->value('id'), 'sort' => 1]);
    }

    public function test_pages_show_their_own_faqs_and_general_pages_do_not(): void
    {
        $this->get('/destinations/tasmania')->assertOk()->assertSee('Questions about Tasmania')->assertSee('How do we get to Tasmania?')->assertSee('"@type":"FAQPage"', false);
        $this->get('/travel-styles/luxury')->assertOk()->assertSee('Questions about luxury trips')->assertSee('What makes a luxury trip?');

        foreach (['/', '/faqs', '/destinations'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('How do we get to Tasmania?')->assertDontSee('What makes a luxury trip?');
        }
    }

    public function test_a_page_without_its_own_faqs_falls_back_to_the_general_ones(): void
    {
        $tas = Destination::where('slug', 'tasmania')->firstOrFail();
        Faq::where('destination_id', $tas->id)->delete();
        $general = Faq::home()->firstOrFail();

        $this->get('/destinations/tasmania')->assertOk()->assertSee($general->question)->assertDontSee('Questions about Tasmania')
            ->assertDontSee('"@type":"FAQPage"', false);
    }

    public function test_admin_can_put_an_faq_on_a_destination_or_style_page(): void
    {
        $admin = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery']);
        $style = TravelStyle::where('slug', 'senior')->firstOrFail();

        $this->actingAs($admin, 'admin')->get('/admin/faqs/create')->assertOk()->assertSee('Destination: Tasmania')->assertSee('Travel style: Senior');
        $this->actingAs($admin, 'admin')->get('/admin/faqs')->assertOk()->assertSee('Destination: Tasmania');

        $this->actingAs($admin, 'admin')->post('/admin/faqs', ['question' => 'Slow Q?', 'answer' => 'A.', 'place' => "travel_style_id:{$style->id}", 'is_active' => '1'])
            ->assertRedirect('/admin/faqs');
        $faq = Faq::where('question', 'Slow Q?')->firstOrFail();
        $this->assertSame($style->id, $faq->travel_style_id);
        $this->assertNull($faq->destination_id);
        $this->actingAs($admin, 'admin')->get("/admin/faqs/{$faq->id}/edit")->assertOk()->assertSee('value="travel_style_id:'.$style->id.'" selected', false);

        // Back to the home page.
        $this->actingAs($admin, 'admin')->put("/admin/faqs/{$faq->id}", ['question' => 'Slow Q?', 'answer' => 'A.', 'place' => '', 'is_active' => '1'])->assertRedirect();
        $this->assertNull($faq->fresh()->travel_style_id);

        $this->actingAs($admin, 'admin')->post('/admin/faqs', ['question' => 'X', 'answer' => 'Y', 'place' => 'destination_id:99999'])->assertSessionHasErrors('place');
    }
}
