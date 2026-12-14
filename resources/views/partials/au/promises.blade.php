{{-- Four promises under the hero. $items: [[title, text], ...] --}}
@php
    $items = $items ?? [['Crafted For You', 'Tailored itineraries for your perfect Australian getaway, every time.'], ['Travel Your Way', 'Choose private chauffeur, coach, or self drive.'],
        ['7-Day Customer Support', 'Support available seven days a week.'], ['Premium Comfort', 'Premium vehicles and comfortable stays for your budget.']];
    $icons = ['map', 'car', 'user', 'shield'];
@endphp
<section class="bg-white py-8" aria-label="Why travel with us" data-reveal="up">
    <ul class="container-x grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($items as $n => [$title, $text])
            <li class="au-perk flex items-start gap-4">
                <span class="grid size-11 shrink-0 place-items-center border border-brand-teal/30 bg-brand-sky text-brand-blue"><x-icon :name="$icons[$n % 4]" class="size-5"/></span>
                <span><span class="block font-display font-bold text-brand-navy">{{ $title }}</span><span class="mt-0.5 block text-[0.85rem] leading-snug text-ink-soft">{{ $text }}</span></span>
            </li>
        @endforeach
    </ul>
</section>
