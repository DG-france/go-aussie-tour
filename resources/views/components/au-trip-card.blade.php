{{-- Package card as on goaussietours.com: photo, "Custom built itinerary", title with the price beside it,
     PACKAGE INCLUSIONS (the tour type's list), Get Free Quote + More Info. --}}
@props(['package', 'level' => 3])
@php
    $p = $package;
    $cover = $p->coverPath();
    $incl = array_slice($p->tourType?->inclusionList() ?? [], 0, 4);
    $icons = ['car', 'clock', 'home', 'book'];
@endphp
<article {{ $attributes->merge(['class' => 'au-lift au-zoom flex h-full flex-col bg-[#f5f5f5] shadow-[0_6px_18px_-8px_rgb(0_0_0/0.35)]']) }}>
    <a href="{{ $p->url() }}" class="relative block aspect-[4/3] overflow-hidden bg-brand-navy-soft" tabindex="-1" aria-hidden="true">
        @if($cover)<x-picture :path="$cover" sizes="(min-width: 1024px) 36rem, 140vw" class="h-full w-full object-cover"/>@endif
        @if($p->booked_month)<span class="absolute inset-x-0 bottom-0 bg-brand-navy/90 px-3 py-2 text-center text-[0.68rem] font-black uppercase tracking-wide text-white"><span class="text-brand-gold">&#9679;</span> {{ $p->booked_month }} People Booked This Month</span>@endif
        @if($p->is_sample)<span class="absolute left-3 top-3 bg-brand-gold px-2.5 py-1 text-xs font-black text-brand-navy">SAMPLE</span>@endif
    </a>
    <div class="flex flex-1 flex-col px-5 pb-5 pt-4">
        <p class="inline-flex items-center gap-1.5 text-[0.65rem] font-black uppercase tracking-[0.08em] text-brand-blue"><x-icon name="calendar" class="size-3.5"/> Custom built itinerary &middot; {{ $p->nights + 1 }} days</p>
        <div class="mt-2 flex items-start justify-between gap-3">
            <h{{ $level }} class="text-[1.1rem] font-bold leading-snug text-brand-navy"><a href="{{ $p->url() }}" class="hover:text-brand-red">{{ $p->title }}</a></h{{ $level }}>
            @if($p->price_from)
                <p class="shrink-0 text-right font-display text-xl font-bold text-brand-navy">@if($p->hasSale())<s class="block font-sans text-xs font-normal text-ink-soft">{{ $p->wasLabel() }}</s>@endif${{ number_format($p->price_from) }}<span class="sr-only"> per person</span></p>
            @else
                <p class="shrink-0 text-sm font-bold text-brand-navy">Price on request</p>
            @endif
        </div>
        @if($p->review_count)<p class="mt-2 text-[0.75rem] text-ink-soft"><span class="tracking-wider text-brand-orange" aria-hidden="true">★★★★★</span> {{ $p->review_count }} Customer Reviews</p>@endif
        @if($incl)
            <p class="mt-4 border-t border-gray-300 pt-3 text-[0.68rem] font-black uppercase tracking-wide text-brand-red">Package inclusions:</p>
            <ul class="mt-2 grid grid-cols-2 gap-x-3 gap-y-2 text-[0.78rem] text-ink">
                @foreach($incl as $n => $line)<li class="flex items-start gap-1.5 leading-snug"><x-icon :name="$icons[$n]" class="mt-0.5 size-3.5 shrink-0 text-brand-blue"/>{{ $line }}</li>@endforeach
            </ul>
        @endif
        <div class="mt-auto flex items-center justify-between gap-3 pt-5">
            <button type="button" class="btn btn-primary btn-sm" data-title="{{ \App\Support\QuoteTitle::for($p->tourType?->slug) }}" data-subtitle="{{ $p->title }}"
                    @click="$store.modal.show({form:'package_quote', packageId: {{ $p->id }}, ...$el.dataset})">Get free quote</button>
            <a href="{{ $p->url() }}" class="inline-flex items-center gap-1 text-[0.8rem] font-bold text-brand-red hover:text-brand-navy">More Info <span class="sr-only">about {{ $p->title }}</span><x-icon name="arrow-right" class="size-3.5"/></a>
        </div>
    </div>
</article>
