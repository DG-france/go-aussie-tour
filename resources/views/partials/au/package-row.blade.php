{{-- Home package row, as on goaussietours.com: a tall photo panel (icon + name) beside an endless row of featured tours.
     Self-drive and coach: panel left, cards run off the right edge of the screen. Chauffeur ($flip): panel right, cards
     finish beside it and run off the left edge. The loop, arrows and dashes are initDecks() in app.js (from lg up; below
     that it is an ordinary swipe carousel).
     Vars: $type, $panel (stem), $panelTitle, $panelSub, $eyebrow, $title, $accent, $text, $flip --}}
@php
    $list = \App\Support\Featured::of($type); $flip = $flip ?? false;
    $icon = ['self-drive' => 'row-self-drive', 'chauffeur-driven' => 'row-chauffeur', 'coach-tours' => 'row-coach'][$type] ?? null;
    $pad = $flip ? 'lg:pl-[50px] lg:pr-[70px]' : 'lg:px-[50px]';
@endphp
@if($list->isNotEmpty())
    <section class="au-deck-row grid grid-cols-1 {{ $flip ? 'au-dotted bg-white lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]' : 'bg-brand-sky-light lg:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]' }}" aria-labelledby="row-{{ $type }}" data-reveal="up">
        <div class="relative isolate flex min-h-64 items-center justify-center overflow-hidden bg-brand-navy p-8 text-center text-white {{ $flip ? 'lg:order-2' : '' }}">
            @if($p = \App\Models\Media::byStem($panel))<x-picture :path="$p->path" alt="" sizes="(min-width: 1024px) 160vw, 200vw" class="absolute inset-0 -z-20 h-full w-full object-cover {{ $flip ? 'object-left' : '' }}"/>@endif
            <div class="absolute inset-0 -z-10 bg-black/50" aria-hidden="true"></div>
            <div>
                @if($icon)<img src="{{ asset("images/site/{$icon}.png") }}" alt="" loading="lazy" class="mx-auto mb-5 h-[4.5rem] w-auto">@endif
                <p class="font-display text-3xl font-bold leading-tight lg:text-[2.5rem]">{{ $panelTitle }}</p>
                <p class="mt-4 text-lg lg:text-xl">{{ $panelSub }}</p>
            </div>
        </div>
        <div class="min-w-0 py-14">
            <div class="px-4 sm:px-8 {{ $pad }}">
                <p class="au-eyebrow">{{ $eyebrow }}</p>
                <h2 id="row-{{ $type }}" class="au-h2 mt-3">{{ $title }} <span class="au-accent block">{{ $accent }}</span></h2>
                <p class="mt-4 max-w-3xl leading-relaxed text-ink-soft">{{ $text }}</p>
                <div class="mt-4 hidden justify-end gap-2.5 lg:flex">
                    @foreach([[-1, 'Previous', 'rotate-180'], [1, 'Next', '']] as [$dir, $label, $turn])
                        <button type="button" data-deck-step="{{ $dir }}" aria-label="{{ $label }} {{ $title }}" class="grid h-14 w-11 place-items-center rounded-md bg-[#4f6373] text-white transition hover:bg-brand-orange hover:text-brand-navy">
                            <span class="grid size-7 place-items-center rounded-full border border-current"><x-icon name="arrow-right" class="size-4 {{ $turn }}"/></span>
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="mt-6 px-4 sm:px-8 {{ $flip ? 'lg:pl-0 lg:pr-[70px]' : 'lg:pl-[50px] lg:pr-0' }}">
                <div class="au-row au-deck" data-deck="{{ $flip ? 'end' : 'start' }}" data-carousel="all" data-autoplay="5000" data-drag-scroll>
                    @foreach($list as $p)<x-au-trip-card :package="$p"/>@endforeach
                </div>
            </div>
            <div class="mt-4 hidden justify-center gap-2 lg:flex" data-deck-dots aria-hidden="true">
                @foreach($list as $p)<span class="h-1 w-8 rounded-full bg-brand-navy/20"></span>@endforeach
            </div>
            <p class="mt-5 px-4 sm:px-8 {{ $pad }}"><a href="{{ route('tours.show', $type) }}" class="inline-flex items-center gap-1.5 text-sm font-black uppercase text-brand-blue">View more packages <x-icon name="arrow-right" class="size-4"/></a></p>
        </div>
    </section>
@endif
