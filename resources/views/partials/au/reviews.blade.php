{{-- "What Our Explorers Say". Shows only reviews switched on in Admin > Testimonials; nothing until then. --}}
@php $list = $testimonials ?? \App\Models\Testimonial::forPage(); @endphp
@if($list->isNotEmpty())
    <section class="bg-white py-16" aria-labelledby="explorers">
        <div class="container-x">
            <p class="au-eyebrow">Traveller reviews</p>
            <h2 id="explorers" class="au-h2 mt-3">What Our Explorers Say</h2>
            <p class="mt-3 max-w-3xl text-ink-soft">Discover the unforgettable experiences of our satisfied travellers who have explored the very best of Australia with our expertly crafted itineraries.</p>
            <ul class="au-row mt-8" data-carousel="all">
                @foreach($list as $r)
                    <li class="rounded-xl bg-[#f2f4f6] p-6">
                        <p class="font-bold text-brand-blue">{{ $r->name }}</p>
                        <blockquote class="mt-4 text-sm leading-relaxed text-ink-soft">{{ $r->quote }}</blockquote>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
