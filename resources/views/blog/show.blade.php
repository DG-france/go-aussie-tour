{{-- Blog post: the article, then the closing call to action. --}}
@extends('layouts.app')
@section('solid_header', '1')

@section('content')
<div class="container-x max-w-4xl py-12 lg:py-16">
    <article class="min-w-0">
        <nav aria-label="Breadcrumb" class="text-sm text-ink-soft"><a class="underline" href="{{ route('blog.index') }}">Blog</a> <span aria-hidden="true">/</span> {{ $post->category ?: 'Travel guide' }}</nav>
        <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">{{ $post->title }}</h1>
        <p class="mt-2 text-sm text-ink-soft">{{ $post->published_at->format('F j, Y') }} &middot; {{ $post->readingMinutes() }} min read</p>
        @if($post->image)
            <div class="mt-6 overflow-hidden rounded-2xl bg-brand-sky"><x-picture :path="$post->image" priority sizes="(min-width: 1024px) 50rem, 100vw" class="max-h-[30rem] w-full object-cover"/></div>
        @endif
        @php
            $t = preg_replace('/[^a-z]/', '', strtolower($post->title));
            $body = preg_replace_callback('~^\s*<h[1-3]>(.*?)</h[1-3]>~s', fn ($m) => preg_replace('/[^a-z]/', '', strtolower(strip_tags($m[1]))) === $t ? '' : $m[0], (string) $post->body);
        @endphp
        <div class="au-prose mt-8">{!! $body !!}</div>
        <p class="mt-10"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Free Quote</button></p>
    </article>
</div>
@include('partials.au.cta')
@endsection
@section('flush_footer', '1')
