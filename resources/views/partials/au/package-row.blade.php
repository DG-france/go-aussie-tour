{{-- Home package row: a tall photo panel beside a carousel of six featured tours. Vars: $type, $panel (stem), $panelTitle,
     $panelSub, $eyebrow, $title, $accent, $text, $flip (panel on the right) --}}
@php $list = \App\Support\Featured::of($type); $flip = $flip ?? false; @endphp
@if($list->isNotEmpty())
    <section class="grid grid-cols-1 {{ $flip ? 'bg-white lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]' : 'bg-brand-sky-light lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]' }}" aria-labelledby="row-{{ $type }}" data-reveal="up">
        <div class="relative isolate flex min-h-56 items-center justify-center overflow-hidden bg-brand-navy p-8 text-center text-white {{ $flip ? 'lg:order-2' : '' }}">
            @if($p = \App\Models\Media::byStem($panel))<x-picture :path="$p->path" alt="" sizes="(min-width: 1024px) 33vw, 100vw" class="absolute inset-0 -z-20 h-full w-full object-cover"/>@endif
            <div class="absolute inset-0 -z-10 bg-brand-navy-dark/45" aria-hidden="true"></div>
            <div><p class="font-display text-2xl font-bold">{{ $panelTitle }}</p><p class="mt-2">{{ $panelSub }}</p></div>
        </div>
        <div class="min-w-0 px-4 py-14 sm:px-8">
            <p class="au-eyebrow">{{ $eyebrow }}</p>
            <h2 id="row-{{ $type }}" class="au-h2 mt-3">{{ $title }} <span class="au-accent">{{ $accent }}</span></h2>
            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-ink-soft">{{ $text }}</p>
            <div class="au-row mt-6" data-carousel="all" data-autoplay="5000" data-drag-scroll>
                @foreach($list as $p)<x-au-trip-card :package="$p"/>@endforeach
            </div>
            <p class="mt-5"><a href="{{ route('tours.show', $type) }}" class="inline-flex items-center gap-1.5 text-sm font-black uppercase text-brand-blue">View more packages <x-icon name="arrow-right" class="size-4"/></a></p>
        </div>
    </section>
@endif
