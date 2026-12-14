@extends('layouts.app')

{{-- Home page copied from goaussietours.com, section by section: hero + survey, trips ticker, promises, "Australia,
     Perfectly Crafted", three ways, why choose, three package rows, reviews, adventure, places, payments, partners,
     travel journal, closing call to action. --}}
@php
    $media = fn (string $stem) => \App\Models\Media::byStem($stem);
    $hero = $media('au-hero') ?? \App\Models\Media::forPath($page->data['hero_image'] ?? null);
    $ticker = $packages->where('is_sample', false)->take(8)->pluck('title');
@endphp
@if($hero)
    @push('head')
        <link rel="preload" as="image" href="{{ $hero->url(1280) }}" imagesrcset="{{ $hero->srcset() }}" imagesizes="(max-width: 40rem) 300vw, 100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
{{-- hero + ticker fill exactly the first screen (.au-fold in app.css), whatever the monitor --}}
<div class="au-fold">
<section class="au-hero relative isolate flex items-center overflow-hidden bg-brand-navy pb-8 pt-24 text-white lg:pt-32" aria-labelledby="hero-title">
    @if($hero)<x-picture :path="$hero->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-navy-dark/80 via-brand-navy-dark/45 to-brand-navy-dark/20" aria-hidden="true"></div>
    <div class="au-hero-grid container-x grid items-center gap-8 lg:grid-cols-2">
        <div class="mobile-center">
            <p class="inline-block border border-brand-gold px-3 py-1 text-sm text-brand-gold">✦ Australia's Premier Tour Operator</p>
            <h1 id="hero-title" class="mt-4 text-[2.2rem] font-bold leading-[1.1] sm:text-6xl">Experience Australia, <span class="block italic text-brand-gold">Tailored to You</span></h1>
            <p class="mt-4 hidden max-w-xl text-base text-white/95 sm:block">Craft your perfect Australian adventure with GoAussieTours. Choose the freedom of a Self-Drive, the luxury of a private Chauffeur, or the ease of a guided Coach tour. No generic packages—just unforgettable experiences.</p>
            <x-google-rating class="mt-4"/>
        </div>
        <div>
            <p class="mb-3 text-center font-display text-xl font-bold sm:text-3xl">Plan the <em class="text-brand-gold">perfect</em> time to explore</p>
            <x-hero-survey/>
        </div>
    </div>
</section>

@if($ticker->isNotEmpty())
    <div class="marquee au-ticker bg-brand-orange py-2.5 text-xs font-black uppercase text-brand-navy" aria-hidden="true">
        <div class="marquee-track">
            @foreach([1, 2] as $copy)
                @foreach($ticker as $t)<span class="whitespace-nowrap px-6">{{ $t }} <span class="pl-8">•</span></span>@endforeach
            @endforeach
        </div>
    </div>
@endif

</div>

@include('partials.au.promises')

<section class="bg-brand-mist py-16" aria-labelledby="crafted" data-reveal="up">
    <div class="container-x grid items-center gap-10 lg:grid-cols-2">
        <div class="aspect-[4/5] overflow-hidden bg-brand-sky">
            @if($p = $media('au-about'))<x-picture :path="$p->path" sizes="(min-width: 1024px) 90rem, 210vw" class="h-full w-full object-cover"/>@endif
        </div>
        <div class="mobile-center">
            <p class="au-eyebrow">Why Go Aussie Tours</p>
            <h2 id="crafted" class="au-h2 mt-3">Australia, <span class="au-accent">Perfectly Crafted.</span></h2>
            <p class="mt-4 text-ink-soft">Escape the ordinary with an exclusive itinerary designed around your passions. From iconic landmarks to secret wilderness spots, we ensure your Australian getaway is an extraordinary experience.</p>
            <ul class="mt-6 space-y-3 text-left">
                @foreach([['100% Tailored Itineraries', 'Your dream Australian vacation requires careful planning. We meticulously design every single aspect to match your unique travel desires.'],
                    ['Expert Local Knowledge', 'Discover hidden gems across the country. Our dedicated Australian specialists provide insider recommendations you simply will not find anywhere.'],
                    ['Zero Stress Planning', 'Leave the stressful logistics completely to us. We secure your premium accommodations, comfortable transport, and unforgettable daily sightseeing activities.']] as [$t, $x])
                    <li class="au-box flex gap-4 border border-gray-200 bg-white p-4">
                        <span class="grid size-9 shrink-0 place-items-center bg-brand-blue text-white"><x-icon name="check" class="size-5"/></span>
                        <span><span class="block font-bold text-brand-navy">{{ $t }}</span><span class="mt-1 block text-sm text-ink-soft">{{ $x }}</span></span>
                    </li>
                @endforeach
            </ul>
            <button type="button" class="btn btn-primary mt-6" @click="$store.modal.show()">Get a quote</button>
        </div>
    </div>
</section>

<section class="bg-white py-16" aria-labelledby="ways" data-reveal="up">
    <div class="container-x">
        <div class="grid items-end gap-4 lg:grid-cols-2">
            <div class="mobile-center">
                <p class="au-eyebrow">How would you like to travel</p>
                <h2 id="ways" class="au-h2 mt-3">Three Ways to See <span class="au-accent">the Real Australia</span></h2>
            </div>
            <p class="mobile-center text-ink-soft">Whether you crave independence, indulgence, or the ease of a group, we have a tour perfectly matched to your travel style.</p>
        </div>
        <ul class="mt-10 grid gap-5 lg:grid-cols-3">
            @foreach($tourTypes as $type)
                @php
                    [$cardTitle, $stem, $explore] = match ($type->slug) {
                        'self-drive' => ['Hit the Road on Your Terms', 'au-type-self-drive', 'Explore Self Drive'],
                        'chauffeur-driven' => ['Luxury Travel, Perfectly Handled', 'au-type-chauffeur', 'Explore Chauffeur'],
                        'coach-tours' => ['Coach Tours', 'au-type-coach', 'Explore Coach Tours'],
                        default => [$type->name, null, 'Explore '.$type->name],
                    };
                    $photo = ($stem ? $media($stem)?->path : null) ?: $type->image;
                @endphp
                <li class="au-lift au-zoom relative isolate flex min-h-[27rem] flex-col justify-end overflow-hidden bg-brand-navy p-6 text-white shadow-card">
                    @if($photo)<x-picture :path="$photo" alt="" sizes="(min-width: 1024px) 50rem, 170vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
                    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-brand-navy-dark via-brand-navy-dark/60 to-transparent" aria-hidden="true"></div>
                    <span class="absolute left-4 top-4 bg-brand-blue px-2.5 py-1 text-[0.65rem] font-black uppercase">{{ $type->name }}</span>
                    <h3 class="text-xl font-bold">{{ $cardTitle }}</h3>
                    <p class="mt-2 text-sm text-white/85">{{ $type->summary }}</p>
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" class="btn btn-primary btn-sm" data-title="{{ \App\Support\QuoteTitle::for($type->slug) }}" data-prefill="Interested in: {{ $type->name }}."
                                @click="$store.modal.show({form:'package_quote', ...$el.dataset})">Get a quote</button>
                        <a href="{{ route('tours.show', $type->slug) }}" class="inline-flex items-center gap-2 text-sm font-black uppercase text-brand-gold">{{ $explore }} <x-icon name="arrow-right" class="size-4"/></a>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>

@include('partials.au.why-choose')

@include('partials.au.package-row', ['type' => 'self-drive', 'panel' => 'au-panel-self-drive', 'panelTitle' => 'Self-Drive Tours Packages', 'panelSub' => 'Enjoy Freedom & Flexibility',
    'eyebrow' => 'Traveller favourite', 'title' => 'Self-Drive Packages', 'accent' => 'The Open Road Awaits',
    'text' => 'Take the wheel and experience Australia’s stunning landscapes strictly on your own terms. We pre-book your premium rental vehicle, comfortable accommodations, and must-do activities. Enjoy total independence with zero planning stress—just pure, uninterrupted adventure.'])
@include('partials.au.package-row', ['type' => 'chauffeur-driven', 'flip' => true, 'panel' => 'au-panel-chauffeur', 'panelTitle' => 'Chauffeur Driven Packages', 'panelSub' => 'Enjoy Comfort & Luxury',
    'eyebrow' => 'Effortless journeys', 'title' => 'Private Chauffeur Packages', 'accent' => 'Let us do the driving',
    'text' => 'Enjoy your Australian holiday completely stress-free with a professional local driver who knows every road, hidden gem, and local secret. Our inclusive chauffeur packages handle all the navigation and logistics — from daily transport to comfortable accommodations — so you can simply relax.'])
@include('partials.au.package-row', ['type' => 'coach-tours', 'panel' => 'au-panel-coach', 'panelTitle' => 'Coach Tours Packages', 'panelSub' => 'Relax & Explore with Others',
    'eyebrow' => 'Effortless group travel', 'title' => 'Coach Tours', 'accent' => 'Share the ultimate Aussie journey',
    'text' => 'Experience Australia’s spectacular sights while sharing the journey with new friends. Our guided coach tours provide modern transport, knowledgeable local guides, and carefully planned itineraries—including comfortable accommodations and daily activities—for an unforgettable holiday.'])

@include('partials.au.reviews')
@include('partials.au.adventure')
@include('partials.au.places')
@include('partials.au.payments')
@include('partials.au.partners')
@include('partials.au.journal')
@include('partials.au.cta')
@endsection
@section('flush_footer', '1')
