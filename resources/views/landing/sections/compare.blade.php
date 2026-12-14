<section data-reveal="up" class="bg-brand-sky-light py-16" aria-labelledby="sec-{{ $n }}">
    <div class="container-x">
        <p class="au-eyebrow mx-auto !flex w-max justify-center">Let us handle everything</p>
        <h2 id="sec-{{ $n }}" class="au-h2 mt-3 text-center">{{ $s['us_title'] }} <span class="au-accent">or {{ $s['them_title'] }}</span></h2>
        <div class="mx-auto mt-10 grid max-w-5xl gap-6 md:grid-cols-2">
            @foreach([['us', $s['us_title'], 'check', 'bg-brand-navy text-white'], ['them', $s['them_title'], 'x', 'bg-white text-ink']] as [$key, $title, $icon, $class])
                <div class="p-7 shadow-card {{ $class }}">
                    <h3 class="text-xl font-bold">{{ $title }}</h3>@if($key === 'them')<p class="mt-1 text-sm text-ink-soft">The DIY Travel Problem</p>@endif
                    <ul class="mt-5 space-y-4">
                        @foreach($s[$key] as [$t, $x])
                            <li class="flex gap-3"><x-icon :name="$icon" class="mt-1 size-4 shrink-0 {{ $key === 'us' ? 'text-brand-gold' : 'text-brand-red' }}"/>
                                <span><span class="block font-bold">{{ $t }}</span><span class="block text-sm opacity-85">{{ $x }}</span></span></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </div>
</section>
