<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Destination;
use App\Models\Media;
use App\Models\Package;
use App\Models\Page;
use App\Models\Post;
use App\Models\TeamMember;
use App\Models\TourType;
use App\Models\TravelStyle;
use App\Services\ImageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Imports the content copied from goaussietours.com (the owner's own site) from database/seeders/data/source/*,
 * written by scripts/source-import/extract.py. Photos referenced as "src:YYYY/MM/file" are downloaded once from the
 * source's uploads folder (cached in storage/app/source-cache); Media.original_name keeps the "src:" reference.
 *
 * Idempotent: rows that already exist are left alone (admin edits survive) unless --refresh is given.
 * FAQs, reviews and the blog text come from ContentSeeder; this adds the blog photos.
 */
class SourceImport extends Command
{
    protected $signature = 'source:import
        {--only= : Comma list of parts: packages,landings,team,posts,extras}
        {--refresh : Overwrite rows that already exist}
        {--no-images : Do not download photos (rows are imported without them)}';

    protected $description = 'Import the tours, landing pages, team and photos copied from goaussietours.com';

    private const SOURCE = 'https://goaussietours.com/wp-content/uploads/';

    private const DATA = 'database/seeders/data/source/';

    /** Landing files that are the three tour-type pages (served by the tour type, at /{slug}). */
    public const TOUR_LANDINGS = ['self-drive', 'chauffeur-driven', 'coach-tours'];

    private array $media = [];

    public function __construct(private ImageService $images)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $only = array_filter(explode(',', (string) $this->option('only')));
        $run = fn (string $part) => ! $only || in_array($part, $only, true);

        // one import at a time (the first full run takes a while: about a thousand photos are downloaded and encoded)
        $lock = Cache::lock('source-import:'.implode(',', $only ?: ['all']), 3 * 3600);
        if (! $lock->get()) {
            $this->warn('An import of these parts is already running.');

            return self::SUCCESS;
        }

        // order matters: landing pages list packages by slug. The lock is released even if a part fails.
        try {
            $run('packages') && $this->packages();
            $run('landings') && $this->landings();
            $run('team') && $this->team();
            $run('posts') && $this->posts();
            $run('extras') && $this->extras();
        } finally {
            $lock->release();
        }

        return self::SUCCESS;
    }

    // ---------------------------------------------------------------- photos

    /** "src:2026/08/file.webp" -> media path (downloaded and stored once). Anything else is returned unchanged. */
    public function image(?string $ref, string $alt = ''): ?string
    {
        if (! $ref || ! str_starts_with($ref, 'src:')) {
            return $ref;
        }
        if (array_key_exists($ref, $this->media)) {
            return $this->media[$ref];
        }
        if ($m = Media::where('original_name', $ref)->first()) {
            return $this->media[$ref] = $m->path;
        }
        if ($this->option('no-images')) {
            return $this->media[$ref] = null;
        }

        $rel = rawurldecode(substr($ref, 4));
        $local = storage_path('app/source-cache/'.$rel);
        if (! is_file($local) || ! filesize($local)) {
            // @mkdir: two imports running side by side can create the same folder at once
            is_dir(dirname($local)) || @mkdir(dirname($local), 0755, true) || is_dir(dirname($local));
            $url = self::SOURCE.implode('/', array_map('rawurlencode', explode('/', $rel)));
            try {
                $res = Http::retry(3, 1500)->timeout(90)->withHeaders(['User-Agent' => 'Mozilla/5.0 (content import)'])->sink($local)->get($url);
                clearstatcache(true, $local);
                if (! $res->successful() || ! filesize($local)) {
                    throw new \RuntimeException('HTTP '.$res->status());
                }
            } catch (\Throwable $e) {
                @unlink($local);
                $this->warn("  photo download failed: $rel ({$e->getMessage()})");

                return $this->media[$ref] = null;
            }
        }

        try {
            $alt = $alt ?: Str::headline(preg_replace(['/-\d+x\d+$/', '/-scaled$/', '/[-_]\d+$/', '/[-_][a-f0-9]{13}$/'], '', pathinfo($rel, PATHINFO_FILENAME)));
            $m = $this->images->store($local, Str::limit($alt, 250, ''), $ref);
        } catch (\Throwable $e) {
            $this->warn("  photo not readable: $rel ({$e->getMessage()})");

            return $this->media[$ref] = null;
        }

        return $this->media[$ref] = $m->path;
    }

    /** Replace every "src:" string in a nested array with its media path. */
    private function resolve(array $data): array
    {
        array_walk_recursive($data, function (&$v) {
            if (is_string($v) && str_starts_with($v, 'src:')) {
                $v = $this->image($v);
            }
        });

        return $data;
    }

    private function json(string $file): array
    {
        return json_decode(File::get(base_path(self::DATA.$file)), true);
    }

    // ---------------------------------------------------------------- packages

    private function packages(): void
    {
        $this->info('Packages');
        $types = TourType::pluck('id', 'slug');
        $dests = Destination::pluck('id', 'slug');
        $styles = TravelStyle::pluck('id', 'slug');
        // travel styles are the themed pages: a tour belongs to a style when that page lists it
        $byStyle = collect($this->json('styles.json'))->mapWithKeys(fn ($slugs, $page) => [str_replace('-tours', '', $page) => $slugs]);
        $created = 0;

        foreach ($this->json('packages.json') as $p) {
            $existing = Package::withTrashed()->where('slug', $p['slug'])->first();
            if ($existing && ! $this->option('refresh')) {
                continue;
            }

            $itinerary = array_map(fn ($d, $n) => [
                'title' => $d['title'], 'body' => $d['body'],
                'images' => array_values(array_filter(array_map(fn ($s) => $this->image($s, "{$p['title']}, day ".($n + 1)), $d['images']))),
            ], $p['itinerary'], array_keys($p['itinerary']));
            $highlights = array_map(fn ($h) => ['title' => $h['title'], 'text' => $h['text'], 'image' => $this->image($h['image'], $h['title'])], $p['highlights']);
            $destination = $dests[$p['destination']] ?? null;
            $paragraphs = array_merge([$p['summary']], $p['description']);

            $pkg = $existing ?? new Package();
            $pkg->fill([
                'tour_type_id' => $types[$p['tour_type']], 'destination_id' => $destination,
                'slug' => $p['slug'], 'title' => $p['title'], 'nights' => $p['nights'],
                'price_from' => $p['price_from'], 'currency' => 'USD',
                'summary' => Str::limit($p['summary'], 480), 'description' => implode('', array_map(fn ($x) => '<p>'.e($x).'</p>', array_filter($paragraphs))),
                'highlights' => $highlights, 'itinerary' => $itinerary, 'overnights' => $p['overnights'],
                'inclusions' => $p['includes'], 'exclusions' => [],
                'is_published' => true, 'is_sample' => false, 'is_featured' => $p['sort'] < 6, 'sort' => 100 + $p['sort'],
                'seo_title' => $p['title'].' | Go Aussie Tours',
                'meta_description' => Str::limit($p['summary'] ?: $p['title'].': a '.($p['nights'] + 1).'-day tour. See the day plan and request a free quote.', 152), 'source_url' => $p['url'],
            ])->save();
            $existing?->trashed() && $existing->restore();

            // New Zealand + Australia combinations are also listed under the Australian region they visit
            $also = collect(['queensland' => 'queensland', 'victoria' => 'victoria', 'tasmania' => 'tasmania', 'kangaroo-island' => 'south-australia'])
                ->filter(fn ($d, $needle) => str_contains($p['slug'], $needle) && ($dests[$d] ?? null) !== $destination)
                ->map(fn ($d) => $dests[$d] ?? null)->filter()->values()->all();
            $pkg->featuredDestinations()->sync($also);
            $pkg->travelStyles()->sync($byStyle->filter(fn ($slugs) => in_array($p['slug'], $slugs, true))->keys()->map(fn ($s) => $styles[$s] ?? null)->filter()->values()->all());

            // cover first, then day photos for the gallery
            $pkg->images()->delete();
            $photos = array_values(array_unique(array_filter([$p['cover'], ...array_map(fn ($d) => $d['images'][0] ?? null, $p['itinerary'])])));
            $n = 0;
            foreach (array_slice($photos, 0, 9) as $ref) {
                if ($path = $this->image($ref, $p['title'])) {
                    $pkg->images()->create(['path' => $path, 'alt' => Media::where('path', $path)->value('alt') ?: $p['title'], 'sort' => $n++]);
                }
            }
            // a tour with no photo on the source borrows its destination's, so cards are never blank
            if (! $n && ($path = Destination::whereKey($destination)->value('image'))) {
                $pkg->images()->create(['path' => $path, 'alt' => $p['title'], 'sort' => 0]);
            }
            $pkg->update(['og_image' => $pkg->images()->first()?->path]);
            $created++;
            $this->line("  {$p['slug']}");
        }

        // the SAMPLE starter packages give way to the real catalogue
        $hidden = Package::where('is_sample', true)->where('is_published', true)->update(['is_published' => false]);
        $this->info("  $created packages imported, $hidden sample packages unpublished");
    }

    // ---------------------------------------------------------------- landing pages

    private function landings(): void
    {
        $this->info('Landing pages');
        foreach (File::files(base_path(self::DATA.'landings')) as $file) {
            $slug = $file->getFilenameWithoutExtension();
            $data = require $file->getPathname();
            // the tour type pages and About have their own routes; every other file is a page at /{slug}
            $own = in_array($slug, self::TOUR_LANDINGS, true) || $slug === 'about';
            $key = in_array($slug, self::TOUR_LANDINGS, true) ? "tour-$slug" : ($slug === 'about' ? 'about' : "landing-$slug");
            if (Page::where('key', $key)->where('template', 'landing')->exists() && ! $this->option('refresh')) {
                continue;
            }
            Page::updateOrCreate(['key' => $key], [
                'slug' => $own ? null : $slug, 'template' => 'landing', 'title' => $data['title'],
                'seo_title' => $data['seo_title'], 'meta_description' => $data['meta_description'],
                'og_image' => $this->image($data['hero_image'] ?? null),
                'data' => ['sections' => $this->resolve($data['sections']), 'source' => "https://goaussietours.com/$slug/"],
                'content' => null, 'noindex' => false,
            ]);
            $this->line("  $slug");
        }
    }

    // ---------------------------------------------------------------- team and blog photos

    private function team(): void
    {
        $this->info('Team (from /meet-our-team)');
        $team = $this->json('team.json');
        foreach ($team as $n => $t) {
            if (TeamMember::where('name', $t['name'])->exists() && ! $this->option('refresh')) {
                continue;
            }
            TeamMember::updateOrCreate(['name' => $t['name']], [
                'role' => $t['role'], 'bio' => $t['bio'], 'image' => $this->image($t['photo'], "{$t['name']}, travel consultant at Go Aussie Tours"),
                'sort' => $n + 1, 'is_active' => true,
            ]);
        }
        $this->line('  '.count($team).' people');
    }

    private function posts(): void
    {
        $this->info('Blog photos');
        foreach ($this->json('posts.json') as $p) {
            $post = Post::where('slug', $p['slug'])->first();
            if ($post && (! $post->image || $this->option('refresh'))) {
                $post->update(['image' => $this->image($p['image'], $p['title'])]);
                $this->line("  {$p['slug']}");
            }
        }
    }

    // ---------------------------------------------------------------- booked / review numbers, maps, reviews, FAQ groups

    /**
     * What the first import left out (data/source/extras.json). Only fills what is empty, so numbers, reviews and lists
     * edited in the admin are never overwritten, and it is safe to run on every deploy.
     */
    private function extras(): void
    {
        $this->info('Extras');
        $data = $this->json('extras.json');

        foreach (Package::whereIn('slug', array_keys($data['packages']))->get() as $pkg) {
            $e = $data['packages'][$pkg->slug];
            foreach (['booked_month' => 'booked_month', 'booked_total' => 'booked_total', 'reviews' => 'review_count'] as $from => $column) {
                if ($pkg->{$column} === null && isset($e[$from])) {
                    $pkg->{$column} = $e[$from];
                }
            }
            // the imported list lost its headings ("Self Drive:", "Exclusive Experiences:")
            if (isset($e['includes']) && ! collect($pkg->inclusions)->contains(fn ($i) => str_ends_with($i, ':'))) {
                $pkg->inclusions = $e['includes'];
            }
            if (! $pkg->map_image && isset($e['map'])) {
                $pkg->map_image = $this->image($e['map'], "Route map: {$pkg->title}");
            }
            if (isset($e['highlights'])) {
                $pkg->highlights = array_map(fn ($h) => is_array($h) && ($h['text'] ?? '') === '' && isset($e['highlights'][$h['title']])
                    ? ['text' => $e['highlights'][$h['title']]] + $h : $h, $pkg->highlights ?? []);
            }
            if (isset($e['note']) && ! str_contains((string) $pkg->description, 'request to upgrade')) {
                $pkg->description .= '<p>'.e($e['note']).'</p>';
            }
            $pkg->save();
        }

        // the source's reviews: the seven general ones are switched on once, the themed pages' own are added
        if (Setting::get('source_reviews_imported') !== '1') {
            Testimonial::where('source', 'goaussietours.com')->update(['is_active' => true]);
            $styles = TravelStyle::pluck('id', 'slug');
            foreach ($data['themes'] as $theme => $block) {
                $style = $styles[str_replace('-tours', '', $theme)] ?? null;
                foreach ($style ? $block['items'] : [] as $n => $r) {
                    Testimonial::firstOrCreate(['name' => $r['name'], 'travel_style_id' => $style],
                        ['quote' => $r['quote'], 'source' => 'goaussietours.com', 'is_placeholder' => false, 'is_active' => true, 'sort' => 100 + $n]);
                }
            }
            Setting::put('source_reviews_imported', '1');
        }

        foreach ($data['faq_topics'] as $question => $topic) {
            Faq::whereNull('topic')->where('question', $question)->update(['topic' => $topic]);
        }
        $this->line('  done');
    }
}
