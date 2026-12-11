{{-- Footer as on goaussietours.com: navy; logo + blurb, Quick Links, Pages, Address. --}}
@php
    $tel = preg_replace('/[^+\d]/', '', $site['phone'] ?? '');
    $logo = \App\Models\Media::forPath($site['logo'] ?? null);
    $logoSrc = $logo ? $logo->url(min(480, max($logo->widths))) : asset('images/site/logo.png').'?v='.@filemtime(public_path('images/site/logo.png'));
@endphp
<footer data-site-footer class="site-footer bg-brand-navy text-white {{ trim(View::yieldContent('flush_footer')) ? '' : 'mt-16' }}">
    <div class="container-x grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_0.8fr_0.9fr_1.2fr] lg:py-20">
        <div>
            <img src="{{ $logoSrc }}" alt="{{ $site['brand_name'] }}" width="360" height="222" class="h-24 w-auto" loading="lazy">
            <p class="mt-5 max-w-xs text-sm leading-relaxed text-white/80">{{ $site['footer_text'] }}</p>
        </div>
        <nav aria-label="Quick links">
            <p class="text-sm font-black uppercase tracking-wide">Quick Links</p>
            <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                @foreach(\App\Models\TourType::active()->get(['name', 'slug']) as $t)
                    <li><a href="{{ route('tours.show', $t->slug) }}">{{ $t->name }}</a></li>
                @endforeach
                <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                <li><a href="{{ route('travel-styles.index') }}">Travel Styles</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
            </ul>
        </nav>
        <nav aria-label="Pages">
            <p class="text-sm font-black uppercase tracking-wide">Pages</p>
            <ul class="mt-4 space-y-2.5 text-sm text-white/80">
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('blog.index') }}">Blog</a></li>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                <li><a href="{{ route('terms') }}">Terms and Conditions</a></li>
                <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('faqs') }}">FAQs</a></li>
                <li><a href="{{ route('credits') }}">Photo Credits</a></li>
            </ul>
        </nav>
        <div class="text-sm text-white/80">
            <p class="text-sm font-black uppercase tracking-wide text-white">Address</p>
            <ul class="mt-4 space-y-3">
                @if(!empty($site['address']))<li class="flex gap-2.5"><x-icon name="pin" class="mt-0.5 size-4 shrink-0"/><span>{{ $site['address'] }}</span></li>@endif
                @if($tel)<li class="flex gap-2.5"><x-icon name="phone" class="mt-0.5 size-4 shrink-0"/><a href="tel:{{ $tel }}">{{ $site['phone_display'] ?: $site['phone'] }}</a></li>@endif
                @if(!empty($site['email']))<li class="flex gap-2.5"><x-icon name="mail" class="mt-0.5 size-4 shrink-0"/><a class="break-all" href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a></li>@endif
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-x flex flex-wrap items-center justify-center gap-3 py-5 text-center sm:justify-between">
            <p class="text-sm text-white/75">&copy; {{ date('Y') }} {{ $site['brand_name'] }}. All rights reserved</p>
            <ul class="flex gap-3">
                @foreach(['facebook_url' => 'facebook', 'instagram_url' => 'instagram'] as $key => $icon)
                    @if(!empty($site[$key]))<li><a href="{{ $site[$key] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($icon) }}"><x-icon :name="$icon" class="size-5"/></a></li>@endif
                @endforeach
            </ul>
        </div>
    </div>
</footer>
