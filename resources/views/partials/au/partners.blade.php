{{-- Partner logo band (white logos on navy). Logos: public/images/partners/*. --}}
@php
    $partners = ['go-irish-tours' => 'Go Irish Tours', 'go-euro-golf' => 'Go Euro Golf', 'stagit' => 'StagIt.ie', 'go-scottish-tours' => 'Go Scottish Tours',
        'go-iceland-tours' => 'Go Iceland Tours', 'henit' => 'HenIt.ie', 'go-asian-tours' => 'Go Asian Tours', 'go-rail-travel' => 'Go Rail Travel', 'go-italia-trips' => 'Go Italia Trips'];
@endphp
<section class="bg-brand-navy py-14 text-white" aria-labelledby="partners">
    <div class="container-x">
        <p class="au-eyebrow on-dark">Trusted network</p>
        <h2 id="partners" class="au-h2 mt-3 !text-white">Our Global <span class="au-accent on-dark">Partner Network</span></h2>
        <p class="mt-3 max-w-md text-sm text-white/80">Working alongside the world’s most respected travel brands to deliver seamless, world-class booking experiences.</p>
        <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-6">
            @foreach($partners as $file => $name)
                <li><img src="{{ asset("images/partners/{$file}.png") }}" alt="{{ $name }}" loading="lazy" class="h-12 w-auto max-w-44 object-contain"></li>
            @endforeach
        </ul>
    </div>
</section>
