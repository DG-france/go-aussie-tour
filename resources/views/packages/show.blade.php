{{-- Package page, laid out like goaussietours.com/package/*: photo hero with the title and survey, duration / price /
     people going strip, "Package Itinerary" tabs, the Enquire Now band (package sidebar form), reviews, payments,
     partners, articles and the closing call to action. --}}
@extends('layouts.app')

@php
    $highlights = $package->highlightItems();
    $tabs = array_filter([
        'itinerary' => $package->itinerary ? 'Itinerary Details' : null,
        'highlights' => $highlights ? 'Tour Highlights' : null,
        'overnights' => $package->overnights ? 'Overnights' : null,
        'includes' => $package->inclusions ? 'Package Includes' : null,
        'map' => $package->map_image ? 'Map' : null,
    ]);
    $first = array_key_first($tabs);
    $cover = \App\Models\Media::forPath($package->coverPath());
@endphp
@if($cover)
    @push('head')
        <link rel="preload" as="image" href="{{ $cover->url(1280) }}" imagesrcset="{{ $cover->srcset() }}" imagesizes="(max-width: 40rem) 300vw, 100vw" fetchpriority="high">
    @endpush
@endif

@section('content')
<section class="relative isolate flex min-h-[22rem] items-center overflow-hidden bg-brand-navy pb-12 pt-28 text-center text-white sm:min-h-[30rem]" aria-labelledby="pkg-title">
    @if($cover)<x-picture :path="$cover->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/60" aria-hidden="true"></div>
    <div class="container-x max-w-4xl">
        <h1 id="pkg-title" class="text-3xl font-bold uppercase sm:text-5xl">{{ $package->title }}</h1>
        @if($package->summary)<p class="mx-auto mt-4 max-w-2xl text-sm sm:text-base">{{ $package->summary }}</p>@endif
        <div class="mx-auto mt-6 max-w-2xl text-left"><x-hero-survey/></div>
    </div>
</section>

<div class="bg-brand-navy-soft py-7 text-white">
    <dl class="container-x grid grid-cols-1 gap-6 text-center sm:grid-cols-3">
        @foreach(array_filter([
            ['clock', 'Duration', '('.($package->nights + 1).' Days / '.$package->nights.' Nights)'],
            ['sparkle', 'Price', $package->price_from ? '$'.number_format($package->price_from) : 'Price on request'],
            $package->booked_total ? ['user', 'People going', $package->booked_total.'+ Booked'] : ['map', 'Tour type', $package->tourType->name],
        ]) as [$icon, $label, $value])
            <div><x-icon :name="$icon" class="mx-auto size-8"/><dt class="mt-2 text-sm uppercase">{{ $label }}</dt><dd class="font-bold text-brand-orange">{{ $value }}</dd></div>
        @endforeach
    </dl>
</div>

<div class="container-x max-w-6xl py-14">
    <div class="min-w-0">
        @if($package->is_sample)
            <p class="mb-6 border-2 border-brand-gold bg-brand-sky-light p-4 font-bold">SAMPLE package: itinerary, inclusions and pricing are placeholders and will be replaced.</p>
        @endif
        <p class="text-center text-lg uppercase text-brand-navy">Package <span class="block font-display text-3xl font-bold text-brand-blue">Itinerary</span></p>
        <div class="au-prose mt-5">{!! $package->description !!}</div>
        @if($package->destination)
            <p class="mt-3 text-sm"><a class="font-bold text-brand-blue underline underline-offset-2" href="{{ route('destinations.show', $package->destination->slug) }}">More trips in {{ $package->destination->name }}</a></p>
        @endif

        @if($tabs)
            <div x-data="{ tab: '{{ $first }}' }" class="mt-8">
                <div class="grid grid-cols-2 gap-1 sm:grid-flow-col sm:grid-cols-none" role="tablist" aria-label="Trip details">
                    @foreach($tabs as $key => $label)
                        <button type="button" role="tab" id="tab-{{ $key }}" aria-controls="panel-{{ $key }}" class="bg-brand-navy-soft px-3 py-3 text-xs font-bold uppercase text-white" @click="tab = '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? '!bg-brand-orange !text-brand-navy' : ''" :aria-selected="tab === '{{ $key }}'">{{ $label }}</button>
                    @endforeach
                </div>

                @if($package->itinerary)
                    <section id="panel-itinerary" role="tabpanel" aria-labelledby="tab-itinerary" x-show="tab === 'itinerary'" class="pt-8">
                        <h2 class="text-2xl font-bold text-brand-navy">Itinerary Details</h2>
                        <ol class="mt-6 border-l-2 border-brand-navy">
                            @foreach($package->itinerary as $day)
                                <li class="relative pb-10 pl-6 sm:pl-10">
                                    <span class="absolute left-0 top-3 h-px w-4 bg-brand-orange sm:w-7" aria-hidden="true"></span>
                                    <div class="grid gap-5 md:grid-cols-2">
                                        <div class="md:order-2">
                                            <p class="text-sm font-bold text-brand-red">Day {{ $loop->iteration }}</p>
                                            <h3 class="mt-1 text-lg font-bold uppercase text-brand-navy">{{ preg_replace('/^day\s*\d+\s*[:–-]\s*/iu', '', $day['title'] ?? '') }}</h3>
                                            <div class="mt-2 space-y-2 text-sm leading-relaxed">@foreach(preg_split('/\R+/', trim((string) ($day['body'] ?? ''))) as $para)@if($para !== '')<p>{{ $para }}</p>@endif @endforeach</div>
                                        </div>
                                        @if(! empty($day['images'][0]))<x-picture :path="$day['images'][0]" sizes="(min-width: 1152px) 33rem, (min-width: 768px) 45vw, 92vw" class="aspect-video w-full object-cover"/>@endif
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                    </section>
                @endif

                @if($highlights)
                    <section id="panel-highlights" role="tabpanel" aria-labelledby="tab-highlights" x-show="tab === 'highlights'" @if($first !== 'highlights') x-cloak @endif class="pt-8">
                        <h2 class="text-2xl font-bold text-brand-navy">Tour Highlights</h2>
                        <ul class="mt-6 grid gap-5 sm:grid-cols-2">
                            @foreach($highlights as $h)
                                <li class="border border-gray-200 bg-white shadow-card">
                                    @if($h['image'])<x-picture :path="$h['image']" sizes="(min-width: 768px) 40rem, 110vw" class="aspect-[3/2] w-full object-cover"/>@endif
                                    <div class="p-4"><h3 class="text-base font-bold text-brand-navy">{{ $h['title'] }}</h3>@if($h['text'])<p class="mt-2 text-sm text-ink-soft">{{ $h['text'] }}</p>@endif</div>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                @if($package->overnights)
                    <section id="panel-overnights" role="tabpanel" aria-labelledby="tab-overnights" x-show="tab === 'overnights'" x-cloak class="pt-8">
                        <h2 class="text-2xl font-bold text-brand-navy">Accommodations</h2>
                        <ul class="mt-4 list-disc space-y-2 pl-6 text-sm">
                            @foreach($package->overnights as $o)<li>@if(! empty($o['nights'])){{ $o['nights'] }} {{ \Illuminate\Support\Str::plural('night', $o['nights']) }} in @endif{{ $o['place'] ?? '' }}</li>@endforeach
                        </ul>
                    </section>
                @endif

                @if($package->map_image)
                    <section id="panel-map" role="tabpanel" aria-labelledby="tab-map" x-show="tab === 'map'" x-cloak class="pt-8">
                        <h2 class="text-2xl font-bold text-brand-navy">Route Map</h2>
                        <x-picture :path="$package->map_image" :alt="'Route map: '.$package->title" sizes="(min-width: 768px) 42rem, 92vw" class="mx-auto mt-4 w-full max-w-2xl"/>
                    </section>
                @endif

                @if($package->inclusions)
                    <section id="panel-includes" role="tabpanel" aria-labelledby="tab-includes" x-show="tab === 'includes'" x-cloak class="pt-8">
                        <h2 class="text-2xl font-bold text-brand-navy">Package Includes</h2>
                        <ul class="mt-4 space-y-2 text-sm">
                            @foreach($package->inclusions as $i)
                                @if(str_ends_with($i, ':'))<li class="pt-3 font-bold text-brand-navy">{{ $i }}</li>
                                @else<li class="flex items-start gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand-blue"/>{{ $i }}</li>@endif
                            @endforeach
                        </ul>
                    </section>
                @endif
            </div>
        @endif

        @if($package->exclusions)
            <section class="mt-10" aria-labelledby="excl"><h2 id="excl" class="text-xl font-bold">Not included</h2>
                <ul class="mt-3 list-disc space-y-1.5 pl-6 text-sm">@foreach($package->exclusions as $i)<li>{{ $i }}</li>@endforeach</ul></section>
        @endif

        @if($package->faqs->isNotEmpty())
            <section class="mt-10" aria-labelledby="pfaq">
                <h2 id="pfaq" class="text-2xl font-bold">Questions about this trip</h2>
                <div class="mt-4 space-y-3">@foreach($package->faqs as $f)<x-faq-item :question="$f->question">{{ $f->answer }}</x-faq-item>@endforeach</div>
            </section>
        @endif
    </div>

</div>

<section class="bg-brand-navy-soft px-4 py-14" aria-labelledby="enquire">
    <div class="mx-auto max-w-3xl bg-white p-5 shadow-2xl sm:p-10">
        <h2 id="enquire" class="text-center text-3xl font-bold uppercase text-brand-navy">Enquire Now</h2>
        <p class="mb-6 mt-1 text-center text-sm text-ink-soft">Check availability and start your booking…</p>
        <x-enquiry-form form-id="package-sidebar" form-name="package_quote" :package="$package" :extras="true" submit-label="Submit Enquiry"/>
    </div>
</section>

@include('partials.au.reviews')
@include('partials.au.payments')
@include('partials.au.partners')
@include('partials.au.journal')
@include('partials.au.cta')
@endsection
@section('flush_footer', '1')
