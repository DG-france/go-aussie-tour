{{-- "Ready to Discover Australia Your Way?" --}}
@php $tel = preg_replace('/[^0-9+]/', '', $site['phone'] ?? ''); @endphp
<section class="bg-white py-16 text-center" aria-labelledby="ready" data-reveal="up">
    <div class="container-x max-w-3xl">
        <p class="au-eyebrow justify-center">Start your journey</p>
        <h2 id="ready" class="au-h2 mt-3">Ready to Discover <span class="au-accent">Australia Your Way?</span></h2>
        <p class="mx-auto mt-4 max-w-xl text-ink-soft">Request your customized itinerary today. Let our dedicated local travel experts craft the perfect Australian holiday—tailored entirely around your style, pace, and budget.</p>
        <button type="button" class="btn btn-primary mt-6" @click="$store.modal.show()">Request a Quote <x-icon name="arrow-right" class="size-4"/></button>
        @if($tel)
            <p class="mt-6 text-xs font-bold uppercase tracking-widest text-ink-soft">Consult with our Aussie travel specialists at</p>
            <p class="mt-1 font-display text-2xl font-bold"><a href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></p>
        @endif
        <ul class="mt-5 flex flex-wrap justify-center gap-x-6 gap-y-2 text-xs">
            @foreach(['Free Consultation', 'No Obligation Quote', 'Fully Customised', '24-Hour Response'] as $x)<li class="inline-flex items-center gap-1.5"><x-icon name="check" class="size-3.5 text-brand-blue"/>{{ $x }}</li>@endforeach
        </ul>
    </div>
</section>
