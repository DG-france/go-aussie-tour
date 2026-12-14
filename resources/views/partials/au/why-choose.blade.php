{{-- Dark "Why Choose Go Aussie Tours?" band with six cards. --}}
<section class="relative isolate overflow-hidden bg-brand-navy-dark py-20 text-white" aria-labelledby="why-choose" data-reveal="up">
    @if($bg = \App\Models\Media::byStem('au-band-why'))<x-picture :path="$bg->path" alt="" sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/90" aria-hidden="true"></div>
    <div class="container-x grid items-center gap-12 lg:grid-cols-[0.85fr_1.15fr]">
        <div class="mobile-center">
            <p class="au-eyebrow on-dark">Why travel with us</p>
            <h2 id="why-choose" class="au-h2 mt-4 !text-white">Why Choose <span class="au-accent on-dark">Go Aussie Tours?</span></h2>
            <x-au-rating class="mt-6"/>
        </div>
        <ul class="grid gap-4 sm:grid-cols-2">
            @foreach([['Curated Journeys', 'Every tour showcases Australia\'s absolute best, from hidden gems to iconic landmarks.', 'map'],
                ['Local Expertise', 'Our Aussie specialists offer authentic tips and deep cultural insights for richer travels.', 'user'],
                ['Tailored for You', 'Whether you want self-drive freedom, chauffeured comfort, or coach tours, we deliver.', 'sparkle'],
                ['Value for All Budgets', 'Affordable, mid-range, and premium luxury options make it easy to explore Australia.', 'diamond'],
                ['Hassle-Free Travel', 'From your transport to accommodations, we expertly handle everything for smooth experiences.', 'check'],
                ['Memories to Last', 'Enjoy breathtaking Australian landscapes and thrilling daily activities that create truly unforgettable moments.', 'star']] as [$t, $x, $icon])
                <li class="au-box border border-white/10 bg-white/5 p-6">
                    <x-icon :name="$icon" class="size-7 text-brand-gold"/>
                    <h3 class="mt-4 text-lg font-bold">{{ $t }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/80">{{ $x }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
