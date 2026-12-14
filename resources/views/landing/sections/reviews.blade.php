{{-- A themed page shows its own reviews (Admin > Testimonials, "What is this review about?" = that travel style). --}}
@php
    $style = \App\Models\TravelStyle::where('slug', str_replace('-tours', '', (string) ($page->slug ?? '')))->value('id');
    $own = $style ? \App\Models\Testimonial::active()->where('travel_style_id', $style)->get() : collect();
@endphp
@include('partials.au.reviews', ['testimonials' => $own->isNotEmpty() ? $own : $testimonials, 'intro' => $s['intro'] ?? null])
