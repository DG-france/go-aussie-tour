{{-- "Stress-Free Payments" cards, copied from the source. [CONFIRM] the online group payment system exists (CONTENT_TO_CONFIRM.md). --}}
<section class="bg-brand-mist py-16" aria-labelledby="payments" data-reveal="up">
    <div class="container-x text-center">
        <p class="au-eyebrow justify-center">Online booking system</p>
        <h2 id="payments" class="au-h2 mt-3">Stress-Free Payments, <span class="au-accent">Simple &amp; Secure.</span></h2>
        <p class="mx-auto mt-4 max-w-2xl text-ink-soft">Planning a group trip should be fun, not stressful. Our easy-to-use payment system eliminates the hassle of chasing down payments — making booking smooth every time.</p>
        <ul class="mt-10 grid gap-4 text-left sm:grid-cols-2 lg:grid-cols-4">
            @foreach([['No More Payment Hassles', 'Each traveller pays individually online, so managing group payments is completely easy and hassle-free.'],
                ['Fast & Secure Payments', 'Enjoy fast, safe, and secure transactions from anywhere in the world — with full confidence and ease.'],
                ['Instant Booking Confirmation', 'Once your group is ready, booking confirmations are sent instantly — straight to everyone’s inbox.'],
                ['Flexible Payment Options', 'Choose the best payment option for your entire group — ensuring a smooth, flexible process from start to finish.']] as $n => [$t, $x])
                <li class="au-box border p-6 {{ $n ? 'border-gray-200 bg-white' : 'border-brand-navy bg-brand-navy text-white' }}">
                    <h3 class="text-base font-bold">{{ $t }}</h3>
                    <p class="mt-3 text-sm leading-relaxed {{ $n ? 'text-ink-soft' : 'text-white/80' }}">{{ $x }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
