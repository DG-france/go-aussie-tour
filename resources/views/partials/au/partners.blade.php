{{-- Partner logo band (white logos on navy). Logos: public/images/partners/*. --}}
@php
    $partners = ['go-irish-tours' => 'Go Irish Tours', 'go-euro-golf' => 'Go Euro Golf', 'stagit' => 'StagIt.ie', 'go-scottish-tours' => 'Go Scottish Tours',
        'go-iceland-tours' => 'Go Iceland Tours', 'henit' => 'HenIt.ie', 'go-asian-tours' => 'Go Asian Tours', 'go-rail-travel' => 'Go Rail Travel', 'go-italia-trips' => 'Go Italia Trips'];
@endphp
<section class="bg-brand-navy py-14 text-white" aria-labelledby="partners" data-reveal="up">
    <div class="container-x">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="au-eyebrow on-dark">Trusted network</p>
                <h2 id="partners" class="au-h2 mt-3 !text-white">Our Global <span class="au-accent on-dark">Partner Network</span></h2>
                <p class="mt-3 max-w-md text-sm text-white/80">Working alongside the world’s most respected travel brands to deliver seamless, world-class booking experiences.</p>
            </div>
            <p class="text-right"><span class="block font-display text-4xl font-bold text-brand-gold">{{ count($partners) }}+</span><span class="text-xs uppercase tracking-widest text-white/60">Global partners</span></p>
        </div>
        <div class="au-marquee mt-8 border-y border-white/10 py-6" style="--marquee-duration: 30s">
            <div class="au-marquee-track">
                @foreach([0, 1] as $copy)
                    <ul class="flex shrink-0 items-center gap-16 pr-16" @if($copy) aria-hidden="true" @endif>
                        @foreach($partners as $file => $name)
                            <li class="shrink-0"><img src="{{ asset("images/partners/{$file}.png") }}" alt="{{ $copy ? '' : $name }}" loading="lazy" class="h-12 w-auto max-w-44 object-contain"></li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
        <p class="mt-6 max-w-md text-xs text-white/60">GoAussieTours proudly partners with 6 leading travel brands across Australia, Ireland, Europe, and Asia — ensuring every traveller gets the best possible experience, wherever they go.</p>
    </div>
</section>
