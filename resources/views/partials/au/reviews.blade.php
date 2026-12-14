{{-- "What Our Explorers Say". Shows the reviews switched on in Admin > Testimonials. --}}
@php $list = $testimonials ?? \App\Models\Testimonial::forPage(); @endphp
@if($list->isNotEmpty())
    <section class="bg-white py-16" aria-labelledby="explorers" data-reveal="up">
        <div class="container-x">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="mobile-center">
                    <p class="au-eyebrow">Traveller reviews</p>
                    <h2 id="explorers" class="au-h2 mt-3">What Our Explorers Say</h2>
                    <p class="mt-3 max-w-3xl text-ink-soft">{{ $intro ?? 'Discover the unforgettable experiences of our satisfied travellers who have explored the very best of Australia with our expertly crafted itineraries.' }}</p>
                </div>
                <x-au-rating class="max-sm:mx-auto"/>
            </div>
            <ul class="au-row au-reviews mt-8" data-carousel="all" data-autoplay="5000" data-drag-scroll>
                @foreach($list as $r)
                    <li class="au-lift rounded-xl bg-[#f2f4f6] p-6">
                        <div class="flex items-center justify-between gap-3 border-b border-gray-200 pb-4">
                            <p class="font-bold text-brand-blue">{{ $r->name }}</p>
                            <p class="shrink-0 text-sm tracking-wider text-brand-orange" aria-label="5 out of 5 stars">★★★★★</p>
                        </div>
                        <blockquote class="mt-4 text-sm leading-relaxed text-ink-soft">{{ $r->quote }}</blockquote>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
