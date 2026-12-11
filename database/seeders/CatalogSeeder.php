<?php

namespace Database\Seeders;

use App\Models\Destination;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\TourType;
use App\Models\TravelStyle;
use Illuminate\Database\Seeder;

/**
 * Tour types, destinations, travel styles and a few clearly-marked SAMPLE packages, from
 * database/seeders/data/australia.php. Photos are linked by stem when ImageSeeder has imported them (not in tests).
 * Only creates rows whose slug does not exist yet, so admin edits are never overwritten.
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = require database_path('seeders/data/australia.php');
        $img = fn (?string $stem) => ImageSeeder::path($stem);

        $i = 0;
        foreach ($data['tour_types'] as $slug => [$name, $icon, $summary, $expect, $inclusions, $stem]) {
            TourType::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'icon' => $icon, 'summary' => $summary, 'description' => '<p>'.e($summary).'</p>',
                'highlights' => $expect, 'inclusions' => $inclusions, 'image' => $img($stem), 'sort' => $i++,
                'seo_title' => preg_replace('/\s+Tours$/i', '', $name).' Tours of Australia',
                'meta_description' => $summary,
            ]);
        }

        $i = 0;
        foreach ($data['destinations'] as $slug => [$name, $stem]) {
            $line = "Trips that visit {$name}.";
            Destination::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => '', 'summary' => $line, 'description' => '<p>'.e($line).'</p>', 'places' => '',
                'image' => $img($stem), 'sort' => $i++, 'is_active' => true,
                'seo_title' => "{$name} Tours", 'meta_description' => "{$line} Self drive, chauffeur driven and coach tours.",
            ]);
        }

        $i = 0;
        foreach ($data['styles'] as $slug => [$name, $landing, $stem]) {
            $sections = collect((require database_path("seeders/data/source/landings/{$landing}.php"))['sections']);
            $intro = $sections->firstWhere('type', 'block') ?? [];
            TravelStyle::firstOrCreate(['slug' => $slug], [
                'name' => $name, 'tagline' => $intro['title'] ?? $name, 'summary' => $intro['paras'][0] ?? '',
                'highlights' => implode("\n", $intro['chips'] ?? []), 'image' => $img($stem), 'sort' => ++$i, 'is_active' => true,
                'seo_title' => "{$name} Tours of Australia",
            ]);
        }

        $sort = (int) Package::withTrashed()->max('sort');
        $styles = array_keys($data['styles']);
        $n = 0;
        foreach ($data['samples'] as $dest => $type) {
            $slug = "sample-{$dest}-{$type}";
            $style = $styles[$n++ % count($styles)];
            if (Package::withTrashed()->where('slug', $slug)->exists()) {
                continue;
            }
            $tour = TourType::where('slug', $type)->firstOrFail();
            $destination = Destination::where('slug', $dest)->firstOrFail();
            $title = "{$destination->name} {$tour->name} Sample";
            $package = Package::create([
                'slug' => $slug, 'tour_type_id' => $tour->id, 'destination_id' => $destination->id,
                'title' => $title, 'nights' => 3, 'price_from' => null, 'currency' => 'USD',
                'summary' => '[SAMPLE] Placeholder itinerary, replaced by the imported tours.',
                'description' => '<p>[SAMPLE] Placeholder itinerary.</p>',
                'highlights' => array_map(fn ($h) => ['title' => "[SAMPLE] Highlight {$h}", 'text' => '[SAMPLE] Text', 'image' => null], range(1, 4)),
                'itinerary' => array_map(fn ($d) => ['title' => "Day {$d}", 'body' => '[SAMPLE] Day plan'], range(1, 4)),
                'inclusions' => ['[SAMPLE] Accommodation'], 'exclusions' => ['[SAMPLE] International flights'],
                'is_published' => true, 'is_featured' => $n <= 3, 'is_sample' => true, 'sort' => ++$sort,
                'seo_title' => $title, 'meta_description' => '[SAMPLE] Placeholder itinerary.',
            ]);
            if ($path = $destination->image) {
                PackageImage::create(['package_id' => $package->id, 'path' => $path, 'alt' => $destination->name, 'sort' => 0]);
            }
            $package->travelStyles()->syncWithoutDetaching(TravelStyle::where('slug', $style)->pluck('id'));
        }
    }
}
