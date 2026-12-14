{{-- Photo hero with the survey, as on goaussietours.com's inner pages (home has its own two-column hero).
     Vars: $image (media path), $eyebrow, $title, $accent, $text, $trust (array), $h1 (default true), $quiz (default true) --}}
@php
    $heroMedia = \App\Models\Media::forPath($image ?? null) ?? \App\Models\Media::byStem('au-head-self-drive');
    $tag = ($h1 ?? true) ? 'h1' : 'h2';
    $quiz = $quiz ?? true;
@endphp
@if($heroMedia)
    @push('head')
        <link rel="preload" as="image" href="{{ $heroMedia->url(1280) }}" imagesrcset="{{ $heroMedia->srcset() }}" imagesizes="(max-width: 40rem) 300vw, 100vw" fetchpriority="high">
    @endpush
@endif
<section class="relative isolate flex overflow-hidden bg-brand-navy pb-10 pt-24 text-center text-white sm:items-center sm:pb-16 sm:pt-36 {{ $quiz ? 'sm:min-h-[40rem]' : 'sm:min-h-[28rem]' }}" aria-labelledby="hero-title">
    @if($heroMedia)<x-picture :path="$heroMedia->path" priority hires sizes="100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
    <div class="absolute inset-0 -z-10 bg-brand-navy-dark/55" aria-hidden="true"></div>
    <div class="container-x max-w-5xl">
        @if(! empty($eyebrow))<p class="au-eyebrow on-dark justify-center">{{ $eyebrow }}</p>@endif
        <{{ $tag }} id="hero-title" class="mt-3 text-[1.8rem] font-bold uppercase sm:text-5xl">{{ $title }}@if(! empty($accent))<span class="mt-2 block font-display normal-case italic text-brand-gold">{{ $accent }}</span>@endif</{{ $tag }}>
        @if(! empty($text))<p class="mx-auto mt-4 max-w-2xl text-sm sm:text-lg">{!! $text !!}</p>@endif
        @if($quiz)<div class="mx-auto mt-6 max-w-2xl text-left"><x-hero-survey/></div>@endif
        @if(! empty($trust))
            <ul class="mt-5 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm font-bold">
                @foreach($trust as $t)<li class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-4 text-brand-gold"/>{{ $t }}</li>@endforeach
            </ul>
        @endif
    </div>
</section>
