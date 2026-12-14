{{-- "Why Choose Go Aussie Tours?": a light band (so it stands apart from the photo rows around it) with the road photo
     shown clearly beside six cards. --}}
<section class="au-why bg-brand-mist py-16 lg:py-24" aria-labelledby="why-choose" data-reveal="up">
    <div class="mx-auto grid w-full max-w-[1312px] items-stretch gap-10 px-4 lg:grid-cols-[0.8fr_1.2fr] lg:gap-14">
        <div class="mobile-center flex w-full flex-col">
            <p class="au-eyebrow max-lg:justify-center">Why travel with us</p>
            <h2 id="why-choose" class="au-h2 mt-3">Why Choose <span class="au-accent block">Go Aussie Tours?</span></h2>
            <div class="relative mt-8 min-h-[18rem] flex-1">
                <div class="absolute inset-0 overflow-hidden rounded-2xl shadow-[0_24px_50px_-28px_rgb(0_48_73/0.6)]">
                    @if($bg = \App\Models\Media::byStem('au-band-why'))<x-picture :path="$bg->path" alt="A road winding along the Australian coast" sizes="(min-width: 1024px) 40rem, 130vw" class="h-full w-full object-cover"/>@endif
                </div>
                <x-au-rating class="absolute bottom-4 left-4 shadow-xl"/>
            </div>
        </div>
        <ul class="grid gap-4 sm:grid-cols-2 sm:gap-5">
            @foreach([['Curated Journeys', 'Every tour showcases Australia\'s absolute best, from hidden gems to iconic landmarks.', 'pin'],
                ['Local Expertise', 'Our Aussie specialists offer authentic tips and deep cultural insights for richer travels.', 'user'],
                ['Tailored for You', 'Whether you want self-drive freedom, chauffeured comfort, or coach tours, we deliver.', 'sparkle'],
                ['Value for All Budgets', 'Affordable, mid-range, and premium luxury options make it easy to explore Australia.', 'diamond'],
                ['Hassle-Free Travel', 'From your transport to accommodations, we expertly handle everything for smooth experiences.', 'check'],
                ['Memories to Last', 'Enjoy breathtaking Australian landscapes and thrilling daily activities that create truly unforgettable moments.', 'star']] as [$t, $x, $icon])
                <li class="au-box au-fact rounded-xl border border-brand-navy/10 bg-white p-5 max-sm:flex max-sm:gap-4 sm:p-6 shadow-[0_10px_30px_-22px_rgb(0_48_73/0.45)]">
                    <span class="au-fact-icon grid size-12 shrink-0 place-items-center rounded-full bg-brand-navy text-brand-gold ring-4 ring-brand-orange/20"><x-icon :name="$icon" class="size-6"/></span>
                    <div>
                        <h3 class="text-lg font-bold text-brand-navy sm:mt-5">{{ $t }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $x }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
