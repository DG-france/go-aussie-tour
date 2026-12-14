{{-- Blogs, as on goaussietours.com/blog: photo hero, then the posts as cards. --}}
@extends('layouts.app')

@section('content')
@include('partials.au.survey-hero', ['image' => \App\Models\Media::byStem('au-head-blog')?->path, 'title' => 'Blogs', 'quiz' => false,
    'text' => 'From insider tips to inspiring stories, our blog is your gateway to unforgettable travel.'])
<section class="bg-white py-16" aria-label="Posts">
    <div class="container-x">
        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <li class="flex flex-col bg-white shadow-card">
                    <div class="relative aspect-[16/10] bg-brand-sky">
                        @if($post->image)<x-picture :path="$post->image" alt="" sizes="(min-width: 1024px) 28rem, (min-width: 768px) 45vw, 92vw" class="absolute inset-0 h-full w-full object-cover"/>@endif
                        @if($post->category)<span class="absolute left-3 top-3 bg-brand-blue px-2.5 py-1 text-[0.65rem] font-black uppercase text-white">{{ $post->category }}</span>@endif
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs text-ink-soft">{{ $post->published_at?->format('F j, Y') }}</p>
                        <h2 class="mt-2 flex-1 text-lg font-bold leading-snug"><a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-red">{{ $post->title }}</a></h2>
                        <p class="mt-2 text-sm text-ink-soft">{{ \Illuminate\Support\Str::limit($post->excerpt, 140) }}</p>
                        <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 border-t border-gray-200 pt-3 text-xs font-black uppercase text-brand-red">Read more <span class="sr-only">about {{ $post->title }}</span>&rarr;</a>
                    </div>
                </li>
            @endforeach
        </ul>
        @if($posts->hasPages())<div class="mt-10">{{ $posts->links() }}</div>@endif
    </div>
</section>
@include('partials.au.cta')
@include('partials.au.adventure')
@include('partials.au.reviews')
@include('partials.au.payments')
@include('partials.au.partners')
@include('partials.au.cta')
@endsection
@section('flush_footer', '1')
