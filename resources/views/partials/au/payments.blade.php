{{-- "Stress-Free Payments", as on goaussietours.com: four cards with a tinted icon (swiped one at a time on phones).
     [CONFIRM] the online group payment system exists (CONTENT_TO_CONFIRM.md). --}}
@php
    // [title, text, icon colour, circle tint, circle edge, icon paths]
    $cards = [
        ['No More Payment Hassles', 'Each traveller pays individually online, so managing group payments is completely easy and hassle-free.', '#EE9B00', 'rgba(238,155,0,.15)', 'rgba(238,155,0,.3)',
            '<rect x="2" y="6" width="18" height="13" rx="2"/><path d="M6 6V5a5 5 0 0 1 10 0v1"/><circle cx="11" cy="13" r="1.5"/>'],
        ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere in the world — with full confidence and ease.', '#0A9396', 'rgba(10,147,150,.1)', 'rgba(10,147,150,.22)',
            '<path d="M11 2s-8 3.5-8 9v5l8 4 8-4v-5c0-5.5-8-9-8-9z"/><polyline points="8,11 10.5,13.5 15,9"/>'],
        ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly — straight to everyone’s inbox.', '#9E6C00', 'rgba(158,108,0,.08)', 'rgba(158,108,0,.2)',
            '<circle cx="11" cy="11" r="9"/><polyline points="7,11 10,14 15,9"/>'],
        ['Flexible Payment Options', 'Choose the best payment option for your entire group — ensuring a smooth, flexible process from start to finish.', '#4CC9F0', 'rgba(76,201,240,.1)', 'rgba(76,201,240,.25)',
            '<rect x="2" y="5" width="18" height="13" rx="2"/><path d="M2 10h18"/><path d="M6 15h2M10 15h4"/>'],
    ];
@endphp
<section class="bg-[#fff9f4] py-16 lg:py-24" aria-labelledby="payments" data-reveal="up">
    <div class="mx-auto w-full max-w-[1312px] px-4 text-center">
        <p class="au-eyebrow justify-center !text-[#0a7a7d]">Online booking system</p>
        <h2 id="payments" class="mt-2 text-[1.9rem] font-bold leading-tight text-[#32373c] sm:text-5xl sm:leading-[1.1]">Stress-Free Payments, <span class="mt-2 block italic text-[#065c6e]">Simple &amp; Secure.</span></h2>
        <p class="mx-auto mt-5 max-w-[700px] leading-relaxed text-[#4a6070]">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments — making booking smooth every time.</p>
        <ul class="au-pay mt-10 text-left sm:grid sm:grid-cols-2 sm:gap-5 lg:mt-12 lg:grid-cols-4" data-carousel="sm" data-autoplay="5000">
            @foreach($cards as $n => [$title, $text, $colour, $tint, $edge, $paths])
                <li class="au-box rounded-[4px] border px-[1.6rem] pb-8 pt-[1.8rem] {{ $n ? 'border-[rgb(0_48_73/0.09)] bg-white shadow-[0_6px_22px_-10px_rgb(0_48_73/0.18)]' : 'border-brand-navy bg-brand-navy' }}">
                    <span class="grid size-12 place-items-center rounded-full" style="background: {{ $tint }}; border: 1px solid {{ $edge }}">
                        <svg viewBox="0 0 22 22" class="size-[22px]" fill="none" stroke="{{ $colour }}" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths !!}</svg>
                    </span>
                    <h3 class="mt-4 text-[1.0625rem] font-bold leading-snug {{ $n ? 'text-brand-navy' : 'text-[#fffefd]' }}">{{ $title }}</h3>
                    <p class="mt-4 text-sm leading-relaxed {{ $n ? 'text-[#4a6070]' : 'text-white/65' }}">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
