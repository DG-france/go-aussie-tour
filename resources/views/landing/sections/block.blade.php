{{-- A copied section: eyebrow, heading, text, ticks, cards, package cards and a button; a photo beside the text when set. --}}
@php
    $photo = \App\Models\Media::forPath($s['image'] ?? null);
    $items = $s['items'] ?? [];
    $packs = collect($s['packages'] ?? [])->map(fn ($slug) => $packagesBySlug[$slug] ?? null)->filter();
    $wide = ! $photo;
@endphp
<section data-reveal="up" class="{{ $n % 2 ? 'bg-brand-mist' : 'bg-white' }} py-16" aria-labelledby="sec-{{ $n }}">
    <div class="container-x">
        <div class="{{ $photo ? 'grid items-center gap-10 lg:grid-cols-2' : '' }}">
            @if($photo)
                <div class="overflow-hidden bg-brand-sky {{ $n % 2 ? 'lg:order-2' : '' }}"><x-picture :path="$photo->path" sizes="(min-width: 1024px) 52rem, 130vw" class="aspect-[4/3] w-full object-cover"/></div>
            @endif
            <div class="mobile-center {{ $wide ? 'mx-auto max-w-3xl text-center' : '' }}">
                @if(! empty($s['eyebrow']))<p class="au-eyebrow {{ $wide ? 'justify-center' : '' }}">{{ $s['eyebrow'] }}</p>@endif
                <h2 id="sec-{{ $n }}" class="au-h2 mt-3">{{ $s['title'] ?? '' }}</h2>
                @foreach($s['paras'] ?? [] as $para)<p class="mt-4 leading-relaxed text-ink-soft">{{ $para }}</p>@endforeach
                @if(! empty($s['chips']))
                    <ul class="mt-5 grid gap-2 text-left sm:grid-cols-2">
                        @foreach($s['chips'] as $chip)<li class="flex items-start gap-2 text-sm"><x-icon name="check" class="mt-1 size-4 shrink-0 text-brand-blue"/>{{ $chip }}</li>@endforeach
                    </ul>
                @endif
                @if(! empty($s['button']) && ! $items && $packs->isEmpty())<button type="button" class="btn btn-primary mt-6" @click="$store.modal.show()">{{ ucfirst($s['button']) }}</button>@endif
            </div>
        </div>
        @if($items)
            <ul class="mt-10 grid gap-5 sm:grid-cols-2 {{ count($items) % 3 === 0 ? 'lg:grid-cols-3' : 'lg:grid-cols-4' }}">
                @foreach($items as $item)
                    <li class="flex flex-col border border-gray-200 bg-white shadow-card">
                        @if($pic = \App\Models\Media::forPath($item['image'] ?? null))<x-picture :path="$pic->path" sizes="(min-width: 1024px) 36rem, 130vw" class="aspect-[3/2] w-full object-cover"/>@endif
                        <div class="flex-1 p-6">
                            <h3 class="text-lg font-bold text-brand-navy">{{ $item['title'] }}</h3>
                            @if(! empty($item['text']))<p class="mt-2 text-sm leading-relaxed text-ink-soft">{{ $item['text'] }}</p>@endif
                            @if(! empty($item['list']))
                                <ul class="mt-4 space-y-1.5 text-sm">@foreach($item['list'] as $line)<li class="flex items-start gap-2"><x-icon name="check" class="mt-1 size-3.5 shrink-0 text-brand-blue"/>{{ $line }}</li>@endforeach</ul>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
        @if($packs->isNotEmpty())
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">@foreach($packs as $p)<x-au-trip-card :package="$p"/>@endforeach</div>
        @endif
        @if(! empty($s['button']) && ($items || $packs->isNotEmpty()))<p class="mt-8 text-center"><button type="button" class="btn btn-primary" @click="$store.modal.show()">{{ ucfirst($s['button']) }}</button></p>@endif
    </div>
</section>
