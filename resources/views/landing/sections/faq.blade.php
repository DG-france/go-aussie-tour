<section data-reveal="up" class="bg-white py-16" aria-labelledby="sec-{{ $n }}">
    <div class="container-x max-w-3xl">
        @if(! empty($s['eyebrow']))<p class="au-eyebrow mx-auto !flex w-max justify-center">{{ $s['eyebrow'] }}</p>@endif
        <h2 id="sec-{{ $n }}" class="au-h2 mt-3 text-center">Frequently Asked Questions</h2>
        <div class="mt-8 divide-y divide-gray-200 border-y border-gray-200">
            @foreach($s['items'] as [$q, $a])
                <details class="group">
                    <summary class="flex list-none items-center justify-between gap-4 py-4 font-bold text-brand-navy"><span>{{ $q }}</span><x-icon name="chevron-down" class="size-5 shrink-0 text-brand-blue transition-transform group-open:rotate-180"/></summary>
                    <p class="pb-5 text-sm leading-relaxed text-ink-soft">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
