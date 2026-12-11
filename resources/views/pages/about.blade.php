{{-- About Us before `php artisan source:import` has loaded the copied sections: the page text from Admin > Pages. --}}
@extends('layouts.inner', ['heroTitle' => 'About Us', 'heroAccent' => null])

@section('main')
    <h1 class="text-center text-3xl font-bold uppercase text-brand-navy sm:text-4xl">{{ $page->title }}</h1>
    <div class="au-prose mt-6">{!! $content !!}</div>
@endsection
