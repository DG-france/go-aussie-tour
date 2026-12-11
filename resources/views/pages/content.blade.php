{{-- Rich-text pages (Admin > Pages, template "content"): hero, the page text, then any packages it lists. --}}
@extends('layouts.inner', ['heroTitle' => $hero[0] ?? 'Experience Australia', 'heroAccent' => $hero[1] ?? 'Tailored to You'])

@section('main')
    <h1 class="text-3xl font-extrabold leading-tight text-brand-blue sm:text-4xl">{{ $h1 ?? $page->title }}</h1>
    <div class="au-prose mt-6">{!! $content !!}</div>
    <p class="mt-10"><button type="button" class="btn btn-primary" @click="$store.modal.show()">Get Free Quote</button></p>
@endsection

@section('after')
    @if($packages->isNotEmpty())
        <section class="bg-brand-sky-light py-16" aria-labelledby="page-pkgs">
            <div class="container-x">
                @include('partials.au.heading', ['id' => 'page-pkgs', 'eyebrow' => 'Signature Journeys', 'title' => 'Our most-loved', 'accent' => 'Journeys'])
                <div class="mx-auto mt-10 grid max-w-6xl gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($packages as $p)<x-au-trip-card :package="$p"/>@endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
