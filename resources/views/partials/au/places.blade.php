{{-- "From Coast to Outback" photo tiles. --}}
<section class="bg-brand-navy py-16 text-white" aria-labelledby="places" data-reveal="up">
    <div class="container-x">
        <p class="au-eyebrow on-dark">Iconic destinations</p>
        <h2 id="places" class="au-h2 mt-3 !text-white">From Coast <span class="text-brand-gold italic">to Outback</span></h2>
        <p class="mt-3 max-w-4xl text-sm text-white/80">Discover a continent of breathtaking contrasts. Our custom tours transport you to Australia’s most extraordinary places—from world-famous iconic landmarks to exclusive hidden gems only locals know.</p>
        <ul class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([['au-place-reef', 'The Great Barrier Reef'], ['au-place-uluru', 'Uluru & The Red Centre'], ['au-place-blue-mountains', 'The Blue Mountains'],
                ['au-place-whitsundays', 'The Whitsunday Islands'], ['au-place-sydney', 'Sydney Harbour'], ['au-place-ocean-road', 'The Great Ocean Road']] as [$stem, $name])
                <li class="relative aspect-[3/2] overflow-hidden bg-brand-navy-soft">
                    @if($p = \App\Models\Media::byStem($stem))<x-picture :path="$p->path" sizes="(min-width: 1024px) 34rem, (min-width: 640px) 60vw, 110vw" class="absolute inset-0 h-full w-full object-cover transition duration-700 hover:scale-105"/>@endif
                    <span class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-brand-navy-dark/90 to-transparent px-4 pb-4 pt-10 font-display text-lg font-bold">{{ $name }}</span>
                </li>
            @endforeach
        </ul>
        <p class="mt-5 text-sm text-white/80">And across the Tasman: Milford Sound, Rotorua Geothermal Parks, Mount Cook/Aoraki, Bay of Islands, Queenstown and Lake Tekapo.</p>
    </div>
</section>
