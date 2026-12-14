{{-- Partner band, as on goaussietours.com: heading and total, then white logos moving across the whole screen with thin
     rules between them (six in view on desktop, three on tablets, one on phones). Logos: public/images/partners/*. --}}
@php
    $partners = ['go-scottish-tours' => 'Go Scottish Tours', 'go-iceland-tours' => 'Go Iceland Tours', 'henit' => 'HenIt.ie', 'go-asian-tours' => 'Go Asian Tours',
        'go-rail-travel' => 'Go Rail Travel', 'go-italia-trips' => 'Go Italia Trips', 'go-irish-tours' => 'Go Irish Tours', 'go-euro-golf' => 'Go Euro Golf', 'stagit' => 'StagIt.ie'];
@endphp
<section class="au-partners overflow-hidden bg-brand-navy py-16 text-white lg:py-24" aria-labelledby="partners" data-reveal="up">
    <div class="mx-auto flex w-full max-w-[1312px] items-end justify-between gap-6 px-4">
        <div class="w-full text-center lg:w-auto lg:text-left">
            <p class="au-eyebrow justify-center !text-[#4cc9f0] lg:justify-start">Trusted network</p>
            <h2 id="partners" class="mt-2 text-[1.9rem] font-bold leading-[1.35] text-[#fffefd] sm:text-5xl sm:leading-[1.35]">Our Global <span class="block italic text-[#ffca3a]">Partner Network</span></h2>
            <p class="mx-auto max-w-[600px] leading-[1.7] text-white/60 lg:mx-0">Working alongside the world’s most respected travel brands to deliver seamless, world-class booking experiences.</p>
        </div>
        <p class="hidden shrink-0 text-right lg:block">
            <span class="block font-display text-[2.8rem] font-bold leading-none text-[#ffca3a]">{{ count($partners) }}+</span>
            <span class="mt-2 block text-[0.7rem] font-bold uppercase tracking-[0.1rem] text-white/55">Global partners</span>
        </p>
    </div>
    <div class="au-logos mt-8 lg:mt-14">
        <div class="au-logos-track">
            @foreach([0, 1] as $copy)
                <ul class="flex shrink-0 items-center" @if($copy) aria-hidden="true" @endif>
                    @foreach($partners as $file => $name)
                        <li class="au-logo"><img src="{{ asset("images/partners/{$file}.png") }}?v=2" alt="{{ $copy ? '' : $name }}" loading="lazy"></li>
                    @endforeach
                </ul>
            @endforeach
        </div>
    </div>
    <div class="mx-auto w-full max-w-[1312px] px-4">
        <p class="mt-8 max-w-[420px] border-t border-transparent text-sm leading-relaxed text-white/55 max-lg:mx-auto max-lg:text-center">GoAussieTours proudly partners with 6 leading travel brands across Australia, Ireland, Europe, and Asia — ensuring every traveller gets the best possible experience, wherever they go.</p>
    </div>
</section>
