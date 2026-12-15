{{-- Meet Our Team, as on goaussietours.com: the team photo as the header, then a card per consultant (photo, name, intro)
     with a "See More" profile pop-up. People: Admin > Team; intro text: Admin > Pages > Meet Our Team. --}}
@extends('layouts.inner', ['adventureOn' => true, 'extrasOn' => true, 'sidebar' => false, 'heroTitle' => 'Meet Our Team', 'heroAccent' => '',
    'heroText' => trim(strip_tags((string) ($content ?? ''))) ?: 'Meet the passionate travel experts who bring your Australia adventure to life.', 'heroImage' => \App\Models\Media::byStem('au-head-team')?->path])

@section('main')
    <h1 class="sr-only">Meet Our Team</h1>
    <div class="text-center">
        <p class="au-eyebrow justify-center">Your travel specialists</p>
        <h2 class="au-h2 mt-3">The people <span class="au-accent">planning your trip</span></h2>
    </div>
    @if($members->isNotEmpty())
        <div x-data="{ open: null }" @keydown.escape.window="open = null" x-effect="document.body.classList.toggle('overflow-hidden', open !== null)">
            {{-- the photos on the source are only 300x240: cards stay about that wide so they are not stretched --}}
            <ul class="mx-auto mt-12 grid max-w-6xl grid-cols-[repeat(auto-fit,minmax(16rem,19rem))] justify-center gap-7" data-reveal="up" data-reveal-stagger>
                @foreach($members as $m)
                    <li class="au-lift au-zoom group flex flex-col overflow-hidden rounded-xl border border-brand-navy/10 bg-white text-center shadow-[0_14px_34px_-24px_rgb(0_48_73/0.55)]">
                        <div class="relative aspect-[5/4] overflow-hidden bg-brand-sky">
                            @if($m->image)<x-picture :path="$m->image" sizes="19rem" class="h-full w-full object-cover object-top"/>
                            @else<span class="grid h-full w-full place-items-center text-brand-blue/60" aria-hidden="true"><x-icon name="users" class="h-20 w-20"/></span>@endif
                            <span class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-brand-navy/70 to-transparent" aria-hidden="true"></span>
                            @if($m->role)<span class="absolute bottom-3 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-brand-orange px-3 py-1 text-[0.65rem] font-black uppercase tracking-[0.14em] text-brand-navy">{{ $m->role }}</span>@endif
                        </div>
                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="font-display text-xl font-bold uppercase tracking-wide text-brand-navy">{{ $m->name }}</h3>
                            @if($m->bio)<p class="mt-3 line-clamp-4 text-[0.92rem] leading-relaxed text-ink-soft">{{ $m->bio }}</p>@endif
                            <p class="mt-auto flex flex-wrap items-center justify-center gap-3 pt-6">
                                <button type="button" class="btn btn-primary btn-sm" @click="open = {{ $m->id }}" aria-haspopup="dialog">See More <span class="sr-only">about {{ $m->name }}</span></button>
                                <button type="button" class="btn btn-outline btn-sm" data-title="Ask {{ $m->name }}" data-prefill="I would like to speak to {{ $m->name }}."
                                        @click="$store.modal.show({form:'package_question', ...$el.dataset})">Ask {{ \Illuminate\Support\Str::before($m->name, ' ') }}</button>
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>

            @foreach($members as $m)
                @php
                    // The popup text copied from the source starts with the full name as a heading (and an empty photo figure):
                    // use that name as the popup title and drop both from the text.
                    $profile = (string) $m->profile;
                    $fullName = preg_match('#<h2[^>]*>(.*?)</h2>#s', $profile, $nm) ? trim(strip_tags($nm[1])) : $m->name;
                    $profile = trim(preg_replace(['#<h2[^>]*>.*?</h2>#s', '#<figure>\s*</figure>#'], '', $profile, 1));
                @endphp
                <div x-show="open === {{ $m->id }}" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-center justify-center bg-brand-navy-dark/80 p-4 backdrop-blur-sm" @click.self="open = null"
                     role="dialog" aria-modal="true" aria-labelledby="member-{{ $m->id }}-name">
                    <div class="relative grid max-h-[90vh] w-full max-w-3xl overflow-y-auto bg-white shadow-2xl sm:grid-cols-[0.8fr_1.2fr]" @click.stop>
                        <button type="button" class="absolute right-3 top-3 z-10 grid size-10 place-items-center rounded-full bg-white/90 text-brand-navy shadow hover:bg-brand-gold" @click="open = null" aria-label="Close profile"><x-icon name="x" class="h-5 w-5"/></button>
                        <div class="relative min-h-56 bg-brand-sky sm:min-h-full">@if($m->image)<x-picture :path="$m->image" sizes="(min-width: 640px) 20rem, 92vw" class="absolute inset-0 h-full w-full object-cover object-top"/>@endif</div>
                        <div class="p-6 sm:p-8">
                            <h3 id="member-{{ $m->id }}-name" class="text-2xl font-bold text-brand-blue sm:text-3xl">{{ $fullName }}</h3>
                            @if($m->role)<p class="mt-1 text-xs font-bold uppercase tracking-[0.16em] text-ink-soft">{{ $m->role }}</p>@endif
                            <div class="au-prose mt-5 text-[0.95rem]">
                                @if($profile !== '' && str_contains($profile, '<')){!! \App\Support\Html::clean($profile) !!}
                                @else @foreach(preg_split('/\R{2,}/', trim(($profile ?: (string) $m->bio))) as $para)@if($para !== '')<p>{{ $para }}</p>@endif @endforeach @endif
                            </div>
                            <button type="button" class="btn btn-primary mt-7" data-title="Ask {{ $m->name }}" data-prefill="I would like to speak to {{ $m->name }}."
                                    @click="open = null; $store.modal.show({form:'package_question', ...$el.dataset})">Ask {{ \Illuminate\Support\Str::before($m->name, ' ') }} a question</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
