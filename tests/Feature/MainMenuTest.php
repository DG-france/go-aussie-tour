<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The header copies goaussietours.com: Home, Self Drive, Chauffeur Driven, Coach Tours, About Us (mega menus) and Request a Quote. */
class MainMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_matches_the_source_order_and_mega_menus(): void
    {
        $this->seedContent();
        $html = $this->get('/about')->assertOk()->getContent();

        $desktop = substr($html, strpos($html, 'aria-label="Main"'));
        $order = array_map(fn ($l) => strpos($desktop, $l), ['>Home</a>', '>Self Drive</a>', '>Chauffeur Driven</a>', '>Coach Tours</a>', '>About Us</a>']);
        $this->assertSame($order, array_values(array_filter($order, 'is_int')), 'every item is there');
        $sorted = $order; sort($sorted);
        $this->assertSame($sorted, $order, 'in the source order');

        foreach (['mega-self', 'mega-chauffeur', 'mega-coach', 'mega-about'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        foreach (['Why Us', 'Meet Our Team', 'Testimonials', 'Blog', 'Request a Quote'] as $card) {
            $this->assertStringContainsString($card, $html);
        }
        $this->assertMatchesRegularExpression('#id="mobile-menu".*?>Home</a>#s', $html);
    }
}
