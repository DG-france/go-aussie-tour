@php
    // Header as on goaussietours.com: logo + Home, Self Drive, Chauffeur Driven, Coach Tours, About Us and an amber
    // "Request a Quote" button. Transparent over the page's hero, solid navy after scrolling.
    $m = fn (string $stem) => \App\Models\Media::byStem($stem)?->path;
    $tours = [
        'self' => ['Self Drive', 'self-drive', 'Your Australian road trip awaits', 'Experience Australia’s stunning landscapes and vibrant culture at your own pace.', 'au-type-self-drive'],
        'chauffeur' => ['Chauffeur Driven', 'chauffeur-driven', 'Sit back, relax, and explore', 'Experience Australia’s stunning landscapes and vibrant culture in ultimate comfort.', 'au-type-chauffeur'],
        'coach' => ['Coach Tours', 'coach-tours', 'Premium guided coach tours', 'Experience Australia’s stunning landscapes and vibrant culture in total comfort and great company.', 'au-type-coach'],
    ];
    $about = [
        ['Why Us', url('/why-us'), 'au-head-why', 'Choosing the right travel company makes all the difference between an ordinary trip and a lifetime experience.'],
        ['Meet Our Team', route('team'), 'au-head-team', 'Get to know the travel experts who turn your trip into a once-in-a-lifetime experience.'],
        ['Testimonials', route('testimonials'), 'au-head-testimonials', 'Hear from travelers about their Australian adventures with us.'],
        ['Blog', route('blog.index'), 'au-head-blog', 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel.'],
    ];
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    $asset = fn (string $f) => asset("images/site/{$f}").'?v='.@filemtime(public_path("images/site/{$f}"));
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : $asset('logo.png');
    $solid = \Illuminate\Support\Facades\View::hasSection('solid_header');
    $phone = $site['phone'] ?? '';
    $tel = preg_replace('/[^0-9+]/', '', $phone);
@endphp
<header class="{{ $solid ? 'sticky' : 'fixed inset-x-0' }} top-0 z-40 text-white transition-colors duration-300"
        x-data="{ mobile: false, menu: null, scrolled: {{ $solid ? 'true' : 'false' }},
                  hover(name) { if (window.matchMedia('(hover: hover)').matches) this.menu = name } }"
        @keydown.escape="mobile = false; menu = null" @click.outside="menu = null"
        @if(! $solid) x-init="scrolled = window.scrollY > 24" @scroll.window.passive="scrolled = window.scrollY > 24" @endif
        :class="scrolled || mobile ? 'bg-brand-navy shadow-lg' : 'bg-transparent'">
    <div class="container-x flex items-center justify-between gap-4 py-2.5">
        <a href="{{ route('home') }}" class="shrink-0" aria-label="{{ $site['brand_name'] }}">
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="360" height="222" class="h-14 w-auto lg:h-16">
        </a>

        <div class="hidden items-center gap-4 lg:flex xl:gap-8">
            <nav class="flex items-center gap-0.5 whitespace-nowrap text-[0.85rem] font-bold uppercase xl:text-[0.95rem]" aria-label="Main">
                <a href="{{ route('home') }}" class="px-2 py-3 hover:text-brand-gold {{ request()->routeIs('home') ? 'text-brand-orange' : '' }} xl:px-3" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                @foreach($tours + ['about' => ['About Us']] as $key => $item)
                    <div @mouseenter="hover('{{ $key }}')" @mouseleave="menu === '{{ $key }}' && (menu = null)">
                        <span class="inline-flex items-center" :class="menu === '{{ $key }}' && 'text-brand-gold'">
                            <a href="{{ $key === 'about' ? route('about') : route('tours.show', $item[1]) }}" class="py-3 pl-2 pr-0.5 hover:text-brand-gold xl:pl-3">{{ $item[0] }}</a>
                            <button type="button" class="py-3 pr-2 xl:pr-3" :aria-expanded="menu === '{{ $key }}'" aria-controls="mega-{{ $key }}" aria-label="Show the {{ $item[0] }} menu"
                                    @click="menu = menu === '{{ $key }}' ? null : '{{ $key }}'">
                                <span class="inline-flex transition" :class="menu === '{{ $key }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                            </button>
                        </span>
                        <div id="mega-{{ $key }}" x-show="menu === '{{ $key }}'" x-cloak x-transition.opacity.duration.200ms class="absolute inset-x-0 top-full whitespace-normal normal-case before:absolute before:inset-x-0 before:-top-4 before:h-4">
                            <div class="container-x">
                                <div class="bg-white p-6 text-brand-navy shadow-2xl">
                                    @if($key === 'about')
                                        <div class="grid grid-cols-4 gap-5">
                                            @foreach($about as [$title, $url, $stem, $text])
                                                <a href="{{ $url }}" class="group block" @click="menu = null">
                                                    <span class="block aspect-[16/9] overflow-hidden bg-brand-sky">@if($p = $m($stem))<x-picture :path="$p" alt="" sizes="20rem" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif</span>
                                                    <span class="mt-3 block font-display text-lg font-bold group-hover:text-brand-red">{{ $title }}</span>
                                                    <span class="mt-1 block text-[0.8rem] font-normal leading-snug text-ink-soft">{{ $text }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="grid grid-cols-[15rem_1fr] gap-8">
                                            <div>
                                                <p class="font-display text-xl font-bold leading-tight">{{ $item[2] }}</p>
                                                <p class="mt-3 text-[0.85rem] font-normal text-ink-soft">{{ $item[3] }}</p>
                                                <a href="{{ route('tours.show', $item[1]) }}" class="btn btn-primary btn-sm mt-5" @click="menu = null">View more packages</a>
                                            </div>
                                            <ul class="grid grid-cols-3 gap-4">
                                                @foreach(\App\Support\Featured::of($item[1]) as $p)
                                                    <li><a href="{{ $p->url() }}" class="group block" @click="menu = null">
                                                        <span class="block aspect-[16/9] overflow-hidden bg-brand-sky">@if($p->coverPath())<x-picture :path="$p->coverPath()" alt="" sizes="16rem" class="h-full w-full object-cover transition duration-500 group-hover:scale-105"/>@endif</span>
                                                        <span class="mt-2 block text-[0.85rem] font-bold leading-snug group-hover:text-brand-red">{{ $p->title }}</span>
                                                    </a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </nav>
            <button type="button" class="btn btn-primary btn-sm" @click="$store.modal.show()">Request a Quote</button>
        </div>

        <button type="button" class="lg:hidden flex shrink-0 items-center gap-2 rounded border-2 border-white py-1.5 pl-4 pr-3 text-xs font-black uppercase tracking-[0.14em]" :aria-expanded="mobile" aria-controls="mobile-menu" @click="mobile = !mobile">
            <span x-text="mobile ? 'Close' : 'Menu'">Menu</span>
            <x-icon name="menu" class="size-6" x-show="!mobile"/>
            <x-icon name="x" class="size-6" x-show="mobile" x-cloak/>
        </button>
    </div>

    <nav id="mobile-menu" class="lg:hidden bg-white text-brand-navy" x-show="mobile" x-cloak aria-label="Mobile"
         x-data="{ sec: 'self' }" x-effect="document.documentElement.classList.toggle('overflow-hidden', mobile)">
        <div class="flex h-[calc(100svh-4.75rem)] flex-col overflow-y-auto overscroll-contain">
            <div class="container-x grid grid-cols-2 gap-2 border-b border-brand-sky py-3">
                <button type="button" class="btn btn-primary btn-sm" @click="mobile = false; $store.modal.show()">Request a Quote</button>
                @if($tel)<a class="btn btn-outline btn-sm" href="tel:{{ $tel }}"><x-icon name="phone" class="size-3.5"/> Call Us</a>
                @else<a class="btn btn-outline btn-sm" href="{{ route('contact') }}">Contact Us</a>@endif
            </div>
            <div class="container-x py-1">
                <a class="block border-b border-brand-sky py-3.5 font-bold" href="{{ route('home') }}">Home</a>
                @foreach($tours + ['about' => ['About Us']] as $key => $item)
                    <div class="border-b border-brand-sky">
                        <button type="button" class="flex w-full items-center justify-between py-3.5 font-bold" :aria-expanded="sec === '{{ $key }}'" aria-controls="m-{{ $key }}" @click="sec = sec === '{{ $key }}' ? null : '{{ $key }}'">
                            {{ $item[0] }}
                            <span class="grid size-7 place-items-center rounded-full bg-brand-sky-light transition" :class="sec === '{{ $key }}' && 'rotate-180'"><x-icon name="chevron-down" class="size-4"/></span>
                        </button>
                        <div id="m-{{ $key }}" x-show="sec === '{{ $key }}'" x-cloak class="pb-4">
                            <div class="grid grid-cols-2 gap-2">
                                @php $tiles = $key === 'about' ? collect($about)->map(fn ($a) => [$a[0], $a[1], $m($a[2])]) : \App\Support\Featured::of($item[1])->map(fn ($p) => [$p->title, $p->url(), $p->coverPath()]); @endphp
                                @foreach($tiles as [$title, $url, $photo])
                                    <a href="{{ $url }}" class="relative block h-28 overflow-hidden bg-brand-navy-soft" @click="mobile = false">
                                        @if($photo)<x-picture :path="$photo" alt="" sizes="(min-width: 640px) 50vw, 100vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                                        <span class="absolute inset-0 bg-gradient-to-t from-brand-navy-dark/90 to-transparent"></span>
                                        <span class="absolute inset-x-3 bottom-2.5 text-[0.8rem] font-bold leading-tight text-white">{{ $title }}</span>
                                    </a>
                                @endforeach
                            </div>
                            <a href="{{ $key === 'about' ? route('about') : route('tours.show', $item[1]) }}" class="mt-3 inline-flex items-center gap-1.5 text-[0.8rem] font-bold uppercase tracking-wider text-brand-blue" @click="mobile = false">{{ $key === 'about' ? 'About Us' : 'View all '.$item[0] }} <x-icon name="arrow-right" class="size-3.5"/></a>
                        </div>
                    </div>
                @endforeach
                <div class="grid grid-cols-2 gap-x-4 py-2 text-[0.9rem] font-bold">
                    @foreach([['Destinations', route('destinations.index')], ['Travel Styles', route('travel-styles.index')], ['All Packages', route('packages.index')], ['FAQs', route('faqs')], ['Contact Us', route('contact')]] as [$t, $u])
                        <a class="flex items-center justify-between border-b border-brand-sky py-3" href="{{ $u }}" @click="mobile = false">{{ $t }} <x-icon name="arrow-right" class="size-3.5 text-brand-blue"/></a>
                    @endforeach
                </div>
            </div>
            <div class="mt-auto bg-brand-sky-light">
                <div class="container-x space-y-2 py-4 text-sm">
                    @if($tel)<a class="flex items-center gap-3 py-1 font-bold" href="tel:{{ $tel }}"><x-icon name="phone" class="size-4 text-brand-blue"/>{{ $site['phone_display'] ?: $phone }}</a>@endif
                    @if($site['email'] ?? '')<a class="flex items-center gap-3 py-1 font-bold" href="mailto:{{ $site['email'] }}"><x-icon name="mail" class="size-4 text-brand-blue"/>{{ $site['email'] }}</a>@endif
                </div>
            </div>
        </div>
    </nav>
</header>
