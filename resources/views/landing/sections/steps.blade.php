<section data-reveal="up" aria-labelledby="sec-{{ $n }}">
    <div class="bg-brand-blue py-10 text-center text-white"><h2 id="sec-{{ $n }}" class="container-x text-2xl font-bold uppercase">{{ $s['title'] }}</h2></div>
    @foreach($s['items'] as $i => [$title, $text, $image])
        <div class="py-14 {{ $i % 2 ? 'bg-brand-sky-light' : 'bg-white' }}">
            <div class="container-x grid items-center gap-8 lg:grid-cols-2">
                <div class="mobile-center">
                    <p class="font-bold italic text-brand-red">Step {{ $i + 1 }}</p>
                    <h3 class="mt-1 text-2xl font-bold text-brand-navy">{{ $title }}</h3>
                    <p class="mt-3 max-w-xl leading-relaxed text-ink-soft">{{ $text }}</p>
                </div>
                @if($pic = \App\Models\Media::forPath($image))<x-picture :path="$pic->path" sizes="(min-width: 1024px) 40rem, 92vw" class="aspect-[4/3] w-full object-cover {{ $i % 2 ? 'lg:order-first' : '' }}"/>@endif
            </div>
        </div>
    @endforeach
</section>
