{{-- "From Our Travel Journal": the latest blog posts. --}}
@php $journal = $posts ?? \App\Models\Post::published()->take(3)->get(); @endphp
@if($journal->isNotEmpty())
    <section class="bg-brand-mist py-16" aria-labelledby="journal" data-reveal="up">
        <div class="container-x">
            <p class="au-eyebrow">Travel inspiration</p>
            <h2 id="journal" class="au-h2 mt-3">From Our <span class="au-accent">Travel Journal</span></h2>
            <ul class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach($journal->take(3) as $post)
                    <li class="au-lift au-zoom flex flex-col bg-white shadow-card">
                        <div class="relative aspect-[16/10] bg-brand-sky">
                            @if($post->image)<x-picture :path="$post->image" alt="" sizes="(min-width: 768px) 28rem, 92vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                            @if($post->category)<span class="absolute left-3 top-3 bg-brand-blue px-2.5 py-1 text-[0.65rem] font-black uppercase text-white">{{ $post->category }}</span>@endif
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="flex-1 text-base font-bold leading-snug"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-red">{{ $post->title }}</a></h3>
                            <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 border-t border-gray-200 pt-3 text-xs font-black uppercase text-brand-red">Read more <span class="sr-only">about {{ $post->title }}</span>&rarr;</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
