{{-- "4.9 ★★★★★ Excellent Rated, 207+ verified reviews" box. Figures and on/off: Admin > Site settings > Google rating. --}}
@if(($site['google_rating_enabled'] ?? '0') === '1' && is_numeric($site['google_rating'] ?? null))
    <div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 rounded-xl border border-white/10 bg-brand-navy px-5 py-3 text-left text-white']) }}>
        <span class="font-display text-3xl font-bold text-brand-gold">{{ $site['google_rating'] }}</span>
        <span class="leading-tight">
            <span class="block text-sm tracking-wider text-brand-gold" aria-hidden="true">★★★★★</span>
            <span class="block text-sm font-bold">Excellent Rated</span>
            @if($n = (int) ($site['google_reviews_count'] ?? 0))<span class="block text-xs text-white/70">{{ $n }}+ verified reviews</span>@endif
        </span>
    </div>
@endif
