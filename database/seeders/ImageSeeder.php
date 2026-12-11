<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Imports the company photos in database/seed-images (source per file in
 * credits.json, shown on /photo-credits; see docs/reference/IMAGE_CREDITS.md) and sets the home hero / share image.
 * Pages, tour types, destinations, styles and packages pick their photos by stem in CatalogSeeder.
 * `php artisan images:import-seed` (run on every deploy) imports any stem listed here that is not in the library yet.
 */
class ImageSeeder extends Seeder
{
    public const ALT = [
        // goaussietours.com design photos (the company's own; reused with the owner's confirmation)
        'au-hero' => 'Aerial view of a beach suburb and rocky coastline in Australia',
        'au-about' => 'Travellers walking towards Uluru at sunset',
        'au-type-self-drive' => 'A car on a coastal road beside rock stacks',
        'au-type-chauffeur' => 'A chauffeur greeting travellers beside Sydney Harbour',
        'au-type-coach' => 'A touring coach in the Australian outback',
        'au-band-why' => 'A winding coastal road seen from above',
        'au-panel-self-drive' => 'A car on an outback road at sunset',
        'au-panel-chauffeur' => 'A chauffeur beside a private car with passengers',
        'au-panel-coach' => 'A touring coach on the road',
        'au-band-adventure' => 'Australian landscape behind the book your dream tour section',
        'au-place-reef' => 'The Great Barrier Reef from above',
        'au-place-whitsundays' => 'White sand and turquoise water in the Whitsunday Islands',
        'au-place-uluru' => 'Uluru in the Red Centre',
        'au-place-sydney' => 'Sydney Harbour with the Opera House and Harbour Bridge',
        'au-place-blue-mountains' => 'The Blue Mountains',
        'au-place-ocean-road' => 'Rock stacks along the Great Ocean Road',
        'au-head-self-drive' => 'Coastline for self drive tours',
        'au-head-chauffeur' => 'Scenery for chauffeur driven tours',
        'au-head-coach' => 'Scenery for coach tours',
        'au-head-about' => 'Australian scenery',
        'au-head-why' => 'Travellers in Australia',
        'au-head-testimonials' => 'Travellers enjoying Australia',
        'au-head-blog' => 'Travel scene in Australia',
        'au-head-contact' => 'Australian coastline',
        'au-head-team' => 'The Go Aussie Tours team',
        'au-dest-new-zealand' => 'Mountain and lake scenery in New Zealand',
        'au-dest-western-australia' => 'Karijini National Park, Western Australia',
        'au-dest-tasmania' => 'Cradle Mountain, Tasmania',
        'au-dest-south-australia' => 'Vineyards at McLaren Vale, South Australia',
        'au-dest-victoria' => 'Apollo Bay, Victoria',
    ];

    public function run(): void
    {
        $dir = database_path('seed-images');
        if (! File::isDirectory($dir)) {
            return;
        }

        $svc = app(ImageService::class);
        foreach (self::ALT as $slug => $alt) {
            $file = "{$dir}/{$slug}.jpg";
            if (File::exists($file) && Media::where('original_name', "{$slug}.jpg")->doesntExist()) {
                $svc->store($file, $alt, "{$slug}.jpg");
            }
        }

        $hero = Media::where('original_name', 'au-hero.jpg')->first();
        $home = Page::where('key', 'home')->first();
        if ($hero && $home && empty($home->data['hero_image'])) {
            $home->update(['data' => array_merge($home->data ?? [], ['hero_image' => $hero->path]), 'og_image' => $hero->path]);
            Setting::put('default_og_image', $hero->path);
        }
    }

    /** Stored path of a seeded photo, or null when it is not imported (e.g. in tests). */
    public static function path(?string $stem): ?string
    {
        return $stem ? Media::where('original_name', "{$stem}.jpg")->value('path') : null;
    }
}
