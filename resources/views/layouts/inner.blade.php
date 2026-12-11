@extends('layouts.app')

{{-- Inner page layout (About fallback, Contact, FAQs, Terms, package and blog pages ...): photo hero (with the survey
     unless quiz=false), the page's own content, then reviews and the closing call to action.
     Data (pass with @extends): heroImage, heroTitle, heroAccent, heroText, quiz (bool), testimonialsOn (bool),
     contactToday (bool). Sections: main, after. --}}
@section('content')
    @include('partials.au.survey-hero', [
        'image' => $heroImage ?? null, 'title' => $heroTitle ?? 'Experience Australia', 'accent' => $heroAccent ?? 'Tailored to You',
        'text' => $heroText ?? null, 'quiz' => $quiz ?? true, 'h1' => false,
    ])
    @hasSection('main')
        <div class="container-x py-14 lg:py-20"><div class="min-w-0">@yield('main')</div></div>
    @endif
    @yield('after')
    @if($testimonialsOn ?? true)@include('partials.au.reviews', ['testimonials' => $testimonials ?? null])@endif
    @if($contactToday ?? true)@include('partials.au.cta')@endif
@endsection
@section('flush_footer', '1')
