{{-- "What Our Explorers Say", as on goaussietours.com: three reviews at a time (one on phones) with round arrows beside
     them, moving on their own. Shows the reviews switched on in Admin > Testimonials. --}}
@php $list = $testimonials ?? \App\Models\Testimonial::forPage(); @endphp
@if($list->isNotEmpty())
    <section class="au-dots relative bg-white py-16 lg:py-24" aria-labelledby="explorers" data-reveal="up">
        <div class="mx-auto w-full max-w-[1312px] px-4">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <div class="mobile-center max-w-[56rem]">
                    <p class="au-eyebrow !text-[#0a7a7d]">Traveller reviews</p>
                    <h2 id="explorers" class="mt-2 text-[1.9rem] font-bold leading-[1.1] text-brand-navy sm:text-5xl">What Our Explorers Say</h2>
                    <p class="mt-3 text-[1.0625rem] font-medium leading-7 text-[#46596a]">{{ $intro ?? 'Discover the unforgettable experiences of our satisfied travellers who have explored the very best of Australia with our expertly crafted itineraries.' }}</p>
                </div>
                <x-au-rating class="max-sm:hidden"/>
            </div>
            <div class="au-rail relative mt-10 sm:px-12">
                <button type="button" data-rail-step="-1" aria-label="Previous review" class="au-rail-btn left-0"><x-icon name="arrow-right" class="size-5 rotate-180"/></button>
                <ul class="au-reviews" data-autoplay="5000" data-drag-scroll>
                    @foreach($list as $r)
                        <li class="au-lift flex min-h-[12.5rem] flex-col rounded-2xl bg-[rgb(0_48_73/0.05)] p-6">
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-base font-semibold text-[#065c6e]">{{ $r->name }}</p>
                                <p class="shrink-0 text-xl tracking-wider text-brand-orange" aria-label="5 out of 5 stars">★★★★★</p>
                            </div>
                            <blockquote class="mt-7 text-sm leading-5 text-[#4a6070]">{{ $r->quote }}</blockquote>
                        </li>
                    @endforeach
                </ul>
                <button type="button" data-rail-step="1" aria-label="Next review" class="au-rail-btn right-0"><x-icon name="arrow-right" class="size-5"/></button>
            </div>
        </div>
    </section>
@endif
