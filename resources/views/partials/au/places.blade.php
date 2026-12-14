{{-- "From Coast to Outback", as on goaussietours.com: a three-column mosaic of tall and short photos (a swipe row on
     phones). Order and tall / short placement are the source's: see .au-mosaic in app.css. --}}
<section class="au-places bg-brand-navy py-16 text-white" aria-labelledby="places" data-reveal="up">
    <div class="mx-auto w-full max-w-[1322px] px-4">
        <div class="text-center md:text-left">
            <p class="au-eyebrow justify-center !text-[#4cc9f0] md:justify-start">Iconic destinations</p>
            <h2 id="places" class="mt-2 text-[1.6rem] font-bold italic leading-[1.1] !text-white sm:text-5xl sm:leading-[1.1]">From Coast <span class="text-[#ffca3a]">to Outback</span></h2>
            <p class="mt-5 max-w-[1200px] text-base font-medium leading-7 text-white/60 md:text-[1.0625rem]">Discover a continent of breathtaking contrasts. Our custom tours transport you to Australia’s most extraordinary places—from world-famous iconic landmarks to exclusive hidden gems only locals know.</p>
        </div>
        <ul class="au-mosaic mt-10" data-carousel="md" data-carousel-light data-autoplay="5000">
            @foreach([['au-place-reef', 'The Great Barrier Reef'], ['au-place-whitsundays', 'The Whitsunday Islands'], ['au-place-uluru', 'Uluru & The Red Centre'],
                ['au-place-sydney', 'Sydney Harbour'], ['au-place-blue-mountains', 'The Blue Mountains'], ['au-place-ocean-road', 'The Great Ocean Road']] as [$stem, $name])
                <li class="au-tile relative overflow-hidden bg-brand-navy-soft">
                    @if($p = \App\Models\Media::byStem($stem))<x-picture :path="$p->path" sizes="(min-width: 1024px) 34rem, (min-width: 768px) 45vw, 130vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                    <h3 class="absolute inset-x-0 bottom-0 z-10 p-5 text-xl font-semibold !text-white md:text-2xl">{{ $name }}</h3>
                </li>
            @endforeach
        </ul>
    </div>
</section>
